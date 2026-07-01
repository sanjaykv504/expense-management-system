<?php

namespace App\Services\Report\Strategies;

use App\Services\Report\ReportStrategyInterface;
use App\Models\Expense;
use App\Enums\ExpenseCategory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CategoryUserReportStrategy implements ReportStrategyInterface
{
    /**
     * Generate report: Total expenses per category for a specific user.
     *
     * Expected parameters:
     * - user_id (int): The ID of the target user.
     */
    public function generate(array $params): array
    {
        if (empty($params['user_id'])) {
            throw new InvalidArgumentException("User ID is required for this report.");
        }

        $userId = $params['user_id'];
        $user = User::find($userId);

        if (!$user) {
            throw new InvalidArgumentException("User not found.");
        }

        // Initialize all categories with 0.0 total
        $reportData = [];
        foreach (ExpenseCategory::cases() as $category) {
            $reportData[$category->value] = 0.0;
        }

        // Query database to aggregate sum of amounts
        $aggregates = Expense::where('user_id', $userId)
            ->select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')
            ->get();

        $grandTotal = 0.0;
        foreach ($aggregates as $row) {
            $catValue = $row->category instanceof ExpenseCategory ? $row->category->value : $row->category;
            $totalAmount = (float) $row->total;
            $reportData[$catValue] = $totalAmount;
            $grandTotal += $totalAmount;
        }

        return [
            'user_id' => $userId,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'categories' => $reportData,
            'total_amount' => $grandTotal
        ];
    }
}
