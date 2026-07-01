<?php

namespace App\Services\Expense;

use App\Models\Expense;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Carbon\Carbon;

class ExpenseService implements ExpenseServiceInterface
{
    /**
     * Get all expenses for a user with optional category and month filters.
     */
    public function getAllForUser(int $userId, ?string $category = null, ?string $month = null): Collection
    {
        $query = Expense::where('user_id', $userId);

        if ($category) {
            $query->where('category', $category);
        }

        if ($month) {
            // Expecting $month in YYYY-MM format
            try {
                $carbonMonth = Carbon::createFromFormat('Y-m', $month);
                $query->whereYear('date', $carbonMonth->year)
                      ->whereMonth('date', $carbonMonth->month);
            } catch (\Exception $e) {
                // Ignore invalid date format and don't apply filter
            }
        }

        return $query->orderBy('date', 'desc')->get();
    }

    /**
     * Create a new expense.
     */
    public function create(array $data, int $userId): Expense
    {
        $data['user_id'] = $userId;
        return Expense::create($data);
    }

    /**
     * Find a specific expense by ID for the given user.
     */
    public function find(int $id, int $userId): ?Expense
    {
        return Expense::where('id', $id)
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Update an expense.
     */
    public function update(int $id, array $data, int $userId): Expense
    {
        $expense = $this->find($id, $userId);

        if (!$expense) {
            throw new ModelNotFoundException("Expense not found or unauthorized.");
        }

        $expense->update($data);
        return $expense;
    }

    /**
     * Delete an expense.
     */
    public function delete(int $id, int $userId): bool
    {
        $expense = $this->find($id, $userId);

        if (!$expense) {
            return false;
        }

        return $expense->delete();
    }
}
