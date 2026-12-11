<?php
class DashboardController {
    private static function date($value, DateTimeZone $timezone) {
        if (!is_string($value)) return false;
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, $timezone);
        return $date && $date->format('Y-m-d') === $value ? $date : false;
    }

    public static function index() {
        Flight::response()->header('Cache-Control', 'no-store');
        $timezone = new DateTimeZone('Indian/Antananarivo');
        $utc = new DateTimeZone('UTC');
        $today = new DateTimeImmutable('today', $timezone);
        $input = Flight::request()->query->getData();
        $startValue = $input['start'] ?? $today->modify('-6 days')->format('Y-m-d');
        $endValue = $input['end'] ?? $today->format('Y-m-d');
        $start = self::date($startValue, $timezone);
        $end = self::date($endValue, $timezone);
        $periodError = '';
        if (!$start || !$end || $end < $start || $start->diff($end)->days > 365) {
            $periodError = 'Choisissez des dates valides, dans le bon ordre, sur 366 jours maximum.';
            Flight::response()->status(422);
            $start = $today->modify('-6 days');
            $end = $today;
        }
        $from = $start->setTimezone($utc)->format('Y-m-d H:i:s');
        $until = $end->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s');
        try {
            $repository = new DashboardRepository(Flight::db());
            $summary = $repository->summary($from, $until, $today->setTimezone($utc)->format('Y-m-d H:i:s'), $today->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s'));
            $revenueByDay = array_column($repository->revenueByDay($from, $until), 'revenue', 'day');
            $history = [];
            for ($day = $start; $day <= $end; $day = $day->modify('+1 day')) {
                $date = $day->format('Y-m-d');
                $history[] = ['day' => $date, 'revenue' => (float)($revenueByDay[$date] ?? 0)];
            }
            $maximumRevenue = max(array_column($history, 'revenue'));
            $chartData = [];
            $chartPoints = [];
            foreach ($history as $index => $entry) {
                $x = count($history) === 1 ? 320 : 28 + 584 * ($index / (count($history) - 1));
                $y = $maximumRevenue > 0 ? 218 - 175 * ($entry['revenue'] / $maximumRevenue) : 218;
                $chartData[] = ['x' => number_format($x, 2, '.', ''), 'y' => number_format($y, 2, '.', ''), 'day' => $entry['day'], 'revenue' => $entry['revenue']];
                $chartPoints[] = number_format($x, 2, '.', '') . ',' . number_format($y, 2, '.', '');
            }
            $labelIndices = count($history) <= 7 ? array_keys($history) : array_unique([0, (int)round((count($history)-1)*.25), (int)round((count($history)-1)*.5), (int)round((count($history)-1)*.75), count($history)-1]);
            Flight::render('admin/dashboard', [
                'title' => 'Tableau de bord', 'summary' => $summary,
                'startValue' => is_string($startValue) ? $startValue : '',
                'endValue' => is_string($endValue) ? $endValue : '', 'periodError' => $periodError,
                'chartData' => $chartData, 'labelIndices' => $labelIndices,
                'chartPoints' => implode(' ', $chartPoints),
                'recentOrders' => $repository->recentOrders($from, $until),
                'recentActivity' => $repository->recentActivity($from, $until),
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::response()->status(503);
            Flight::render('error', ['title' => 'Tableau de bord indisponible', 'message' => 'Réessayez dans quelques instants.']);
        }
    }
}
