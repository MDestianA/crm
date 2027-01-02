<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MonthlyCounts
{
    /**
     * Return record counts keyed by YYYY-MM for a date range.
     *
     * @param  callable(\Illuminate\Database\Query\Builder): void|null  $scope
     * @return array<string, int>
     */
    public static function forPeriod(
        string $table,
        string $dateColumn,
        CarbonImmutable $start,
        CarbonImmutable $end,
        ?callable $scope = null,
    ): array {
        $monthExpression = match (DB::connection()->getDriverName()) {
            'mysql', 'mariadb' => "DATE_FORMAT({$dateColumn}, '%Y-%m')",
            'sqlite' => "strftime('%Y-%m', {$dateColumn})",
            'pgsql' => "TO_CHAR({$dateColumn}, 'YYYY-MM')",
            default => throw new RuntimeException('Monthly dashboard counts are not supported for this database driver.'),
        };

        $query = DB::table($table)
            ->selectRaw("{$monthExpression} as month_key, COUNT(*) as aggregate")
            ->whereBetween($dateColumn, [$start, $end]);

        if ($scope !== null) {
            $scope($query);
        }

        return $query
            ->groupByRaw($monthExpression)
            ->pluck('aggregate', 'month_key')
            ->map(fn ($count) => (int) $count)
            ->all();
    }
}
