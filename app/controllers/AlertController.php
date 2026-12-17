<?php

class AlertController
{
    public static function index(): void
    {
        Flight::response()->header('Cache-Control', 'no-store');

        $query = Flight::request()->query->getData();
        $tab = $query['onglet'] ?? 'stock';

        if (!in_array($tab, ['stock', 'commandes'], true)) {
            $tab = 'stock';
        }

        try {
            $repository = new AlertModel(Flight::db());

            $stockBas = $repository->stockBas();
            $commandesEnRetard = $repository->commandesEnRetard();

            Flight::render('alerts', [
                'title' => 'Alertes',
                'tab' => $tab,
                'stockBas' => $stockBas,
                'commandesEnRetard' => $commandesEnRetard,
                'stockSeuil' => AlertModel::STOCK_BAS,
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());

            Flight::response()->status(503);
            Flight::render('error', [
                'title' => 'Alertes indisponibles',
                'message' => 'Réessayez dans quelques instants.',
            ]);
        }
    }
}
