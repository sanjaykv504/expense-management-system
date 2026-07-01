<?php

namespace App\Services\Report;

use App\Services\Report\Strategies\CategoryMonthlyReportStrategy;
use App\Services\Report\Strategies\AverageDailyMonthlyReportStrategy;
use App\Services\Report\Strategies\CategoryUserReportStrategy;
use InvalidArgumentException;

class ReportService
{
    /**
     * The map of registered report types to their strategy classes.
     *
     * @var array<string, class-string<ReportStrategyInterface>>
     */
    protected array $strategies = [
        'category_monthly' => CategoryMonthlyReportStrategy::class,
        'average_daily' => AverageDailyMonthlyReportStrategy::class,
        'category_user' => CategoryUserReportStrategy::class,
    ];

    /**
     * Generate report by type.
     *
     * @param string $type
     * @param array $params
     * @return array
     * @throws InvalidArgumentException
     */
    public function generateReport(string $type, array $params): array
    {
        if (!array_key_exists($type, $this->strategies)) {
            throw new InvalidArgumentException("Report type '{$type}' is not supported.");
        }

        $strategyClass = $this->strategies[$type];
        
        /** @var ReportStrategyInterface $strategy */
        $strategy = new $strategyClass();

        return $strategy->generate($params);
    }
}
