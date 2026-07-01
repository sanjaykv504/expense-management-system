<?php

namespace App\Http\Controllers;

use App\Services\Report\ReportService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReportController extends Controller
{
    protected ReportService $reportService;

    /**
     * Inject the ReportService.
     */
    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display reports page with consolidated filters.
     */
    public function index(Request $request): View
    {
        $currentUserId = Auth::id();

        // Retrieve query parameter filters, falling back to defaults if not present
        $selectedMonth = $request->query('month', date('Y-m'));
        $selectedUserId = $currentUserId;

        $monthlyCategoryReport = [];
        $averageDailyReport = [];
        $userCategoryReport = [];
        $error = null;

        try {
            // Report 1: Total expenses per category for a specific month (current user)
            $monthlyCategoryReport = $this->reportService->generateReport('category_monthly', [
                'user_id' => $currentUserId,
                'month' => $selectedMonth,
            ]);

            // Report 2: Average daily expenses for a specific month (current user)
            $averageDailyReport = $this->reportService->generateReport('average_daily', [
                'user_id' => $currentUserId,
                'month' => $selectedMonth,
            ]);

            // Report 3: Total expenses per category for a specific user (current user only)
            $userCategoryReport = $this->reportService->generateReport('category_user', [
                'user_id' => $selectedUserId,
            ]);
        } catch (\Exception $e) {
            $error = $e->getMessage();
        }

        return view('reports.index', compact(
            'selectedMonth',
            'selectedUserId',
            'monthlyCategoryReport',
            'averageDailyReport',
            'userCategoryReport',
            'error'
        ));
    }
}
