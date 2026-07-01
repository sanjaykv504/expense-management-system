<?php

namespace App\Http\Controllers;

use App\Services\Expense\ExpenseServiceInterface;
use App\Enums\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    protected ExpenseServiceInterface $expenseService;

    /**
     * Inject the ExpenseServiceInterface.
     */
    public function __construct(ExpenseServiceInterface $expenseService)
    {
        $this->expenseService = $expenseService;
    }

    /**
     * Display the authenticated user dashboard.
     */
    public function index(Request $request): View
    {
        $userId = Auth::id();
        $category = $request->query('category');
        $month = $request->query('month'); // Expecting format: YYYY-MM

        // Fetch filtered expenses for the list
        $expenses = $this->expenseService->getAllForUser($userId, $category, $month);

        // Fetch all user expenses to compute quick statistics
        $allExpenses = $this->expenseService->getAllForUser($userId);

        $now = Carbon::now();
        $currentYear = $now->year;
        $currentMonth = $now->month;

        $thisMonthExpenses = $allExpenses->filter(function ($expense) use ($currentYear, $currentMonth) {
            return $expense->date->year === $currentYear && $expense->date->month === $currentMonth;
        });

        $totalThisMonth = $thisMonthExpenses->sum('amount');
        
        $daysInMonth = $now->daysInMonth;
        $avgDailyThisMonth = $daysInMonth > 0 ? ($totalThisMonth / $daysInMonth) : 0.0;

        $totalAllTime = $allExpenses->sum('amount');
        
        $categories = ExpenseCategory::cases();

        return view('dashboard', compact(
            'expenses',
            'categories',
            'category',
            'month',
            'totalThisMonth',
            'avgDailyThisMonth',
            'totalAllTime'
        ));
    }
}
