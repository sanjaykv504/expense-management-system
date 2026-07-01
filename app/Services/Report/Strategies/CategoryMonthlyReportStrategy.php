<?php

namespace App\Services\Report\Strategies;

use App\Services\Report\ReportStrategyInterface;
use App\Models\Expense;
use App\Enums\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CategoryMonthlyReportStrategy implements ReportStrategyInterface
{
    /**
     * Generate report: Total expenses per category for a user in a specific month.
     *
     * Expected parameters:
     * - user_id (int): The ID of the user.
     * - month (string): The month in 'YYYY-MM' format.
     */
    public function generate(array $params): array
    {
        if (empty($params['user_id'])) {
            throw new InvalidArgumentException("User ID is required for this report.");
        }
        if (empty($params['month'])) {
            throw new InvalidArgumentException("Month (YYYY-MM) is required for this report.");
        }

        $userId = $params['user_id'];
        $month = $params['month'];

        try {
            $carbon = Carbon::createFromFormat('Y-m', $month);
        } catch (\Exception $e) {
            throw new InvalidArgumentException("Invalid month format. Expected 'YYYY-MM'.");
        }

        // Initialize all categories with 0.0 total
        $reportData = [];
        foreach (ExpenseCategory::cases() as $category) {
            $reportData[$category->value] = 0.0;
        }

        // Query database to aggregate sum of amounts
        $aggregates = Expense::where('user_id', $userId)
            ->whereYear('date', $carbon->year)
            ->whereMonth('date', $carbon->month)
            ->select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')
            ->get();

        $grandTotal = 0.0;
        foreach ($aggregates as $row) {
            // Since category might be cast to Enum or stored as raw value:
            $catValue = $row->category instanceof ExpenseCategory ? $row->category->value : $row->category;
            $totalAmount = (float) $row->total;
            $reportData[$catValue] = $totalAmount;
            $grandTotal += $totalAmount;
        }

        return [
            'month' => $month,
            'month_label' => $carbon->format('F Y'),
            'categories' => $reportData,
            'total_amount' => $grandTotal
        ];
    }
}
