<?php

namespace App\Services\Report;

interface ReportStrategyInterface
{
    /**
     * Generate report data based on parameters.
     *
     * @param array $params
     * @return array
     */
    public function generate(array $params): array;
}
