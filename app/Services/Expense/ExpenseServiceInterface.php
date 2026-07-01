<?php

namespace App\Services\Expense;

use App\Models\Expense;
use Illuminate\Support\Collection;

interface ExpenseServiceInterface
{
    /**
     * Get all expenses for a user with optional category and month filters.
     */
    public function getAllForUser(int $userId, ?string $category = null, ?string $month = null): Collection;

    /**
     * Create a new expense.
     */
    public function create(array $data, int $userId): Expense;

    /**
     * Find a specific expense by ID for the given user.
     */
    public function find(int $id, int $userId): ?Expense;

    /**
     * Update an expense.
     */
    public function update(int $id, array $data, int $userId): Expense;

    /**
     * Delete an expense.
     */
    public function delete(int $id, int $userId): bool;
}
