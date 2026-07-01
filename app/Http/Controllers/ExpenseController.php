<?php

namespace App\Http\Controllers;

use App\Services\Expense\ExpenseServiceInterface;
use App\Http\Requests\Expense\StoreExpenseRequest;
use App\Http\Requests\Expense\UpdateExpenseRequest;
use App\Enums\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExpenseController extends Controller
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
     * Display a listing of expenses (with optional filters).
     */
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $month = $request->query('month'); // Expecting format: YYYY-MM
        
        $expenses = $this->expenseService->getAllForUser(Auth::id(), $category, $month);
        $categories = ExpenseCategory::cases();

        return view('dashboard', compact('expenses', 'categories', 'category', 'month'));
    }

    /**
     * Store a newly created expense in storage.
     */
    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $this->expenseService->create($request->validated(), Auth::id());

        return redirect()->route('dashboard')->with('success', 'Expense logged successfully!');
    }

    /**
     * Show the form for editing the specified expense.
     */
    public function edit(int $id): View
    {
        $expense = $this->expenseService->find($id, Auth::id());

        if (!$expense) {
            abort(404, "Expense not found or unauthorized.");
        }

        $categories = ExpenseCategory::cases();

        return view('expenses.edit', compact('expense', 'categories'));
    }

    /**
     * Update the specified expense in storage.
     */
    public function update(UpdateExpenseRequest $request, int $id): RedirectResponse
    {
        try {
            $this->expenseService->update($id, $request->validated(), Auth::id());
            return redirect()->route('dashboard')->with('success', 'Expense updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified expense from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $deleted = $this->expenseService->delete($id, Auth::id());

        if (!$deleted) {
            return redirect()->route('dashboard')->with('error', 'Failed to delete expense or unauthorized.');
        }

        return redirect()->route('dashboard')->with('success', 'Expense deleted successfully!');
    }
}
