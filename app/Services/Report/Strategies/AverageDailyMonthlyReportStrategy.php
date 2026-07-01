<?php

namespace App\Services\Report\Strategies;

use App\Services\Report\ReportStrategyInterface;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AverageDailyMonthlyReportStrategy implements ReportStrategyInterface
{
    /**
     * Generate report: Average daily expenses for a specific month.
     * Also returns day-by-day totals for charting.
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

        $daysInMonth = $carbon->daysInMonth;

        // Initialize daily data with 0.0 for every day in the month
        $dailyData = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dailyData[$day] = 0.0;
        }

        // Fetch matching expenses
        $expenses = Expense::where('user_id', $userId)
            ->whereYear('date', $carbon->year)
            ->whereMonth('date', $carbon->month)
            ->get();

        $totalSpent = 0.0;
        foreach ($expenses as $expense) {
            $dayNum = $expense->date->day;
            $amount = (float) $expense->amount;
            $dailyData[$dayNum] += $amount;
            $totalSpent += $amount;
        }

        // Compute average daily expense
        $averageDaily = $daysInMonth > 0 ? ($totalSpent / $daysInMonth) : 0.0;

        return [
            'month' => $month,
            'month_label' => $carbon->format('F Y'),
            'total_spent' => $totalSpent,
            'days_in_month' => $daysInMonth,
            'average_daily_expense' => round($averageDaily, 2),
            'daily_breakdown' => $dailyData
        ];
    }
}
