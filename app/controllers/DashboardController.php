<?php
class DashboardController {
    public static function index() {
        Flight::response()->header('Cache-Control', 'no-store');
        try {
            $repository = new DashboardRepository(Flight::db());
            $summary = $repository->summary();
            $revenueByDay = array_column($repository->revenueByDay(), 'revenue', 'day');
            $today = new DateTimeImmutable('today');
            $history = [];
            for ($offset = 6; $offset >= 0; $offset--) {
                $day = $today->sub(new DateInterval('P' . $offset . 'D'))->format('Y-m-d');
                $history[] = ['day' => $day, 'revenue' => (float)($revenueByDay[$day] ?? 0)];
            }

            $maximumRevenue = max(array_column($history, 'revenue'));
            $chartData = [];
            $chartPoints = [];
            foreach ($history as $index => $entry) {
                $x = 28 + 584 * ($index / (count($history) - 1));
                $y = $maximumRevenue > 0
                    ? 218 - 175 * ($entry['revenue'] / $maximumRevenue)
                    : 130;
                $chartData[] = [
                    'x' => number_format($x, 2, '.', ''),
                    'y' => number_format($y, 2, '.', ''),
                    'day' => $entry['day'],
                    'revenue' => $entry['revenue'],
                ];
                $chartPoints[] = number_format($x, 2, '.', '') . ',' . number_format($y, 2, '.', '');
            }

            Flight::render('admin/dashboard', [
                'title' => 'Tableau de bord',
                'summary' => $summary,
                'chartData' => $chartData,
                'chartPoints' => implode(' ', $chartPoints),
                'recentOrders' => $repository->recentOrders(),
                'recentActivity' => $repository->recentActivity(),
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            Flight::response()->status(503);
            Flight::render('error', [
                'title' => 'Tableau de bord indisponible',
                'message' => 'Réessayez dans quelques instants.',
            ]);
        }
    }
}
