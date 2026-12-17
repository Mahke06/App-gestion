<?php
class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = new OrderModel(Flight::db());
        Flight::json($liste->listing(null, 1)['orders']);
    }

    public static function lire(int $id): void
    {
        $modele = new OrderModel(Flight::db());
        Flight::json($modele->find($id, null));
    }
}
