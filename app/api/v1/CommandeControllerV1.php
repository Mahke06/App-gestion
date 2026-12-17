<?php

class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = new OrderModel(Flight::db());
        Reponse::ok($liste->listing(null, 1)['orders']);
    }

    public static function lire($id): void
    {
        $id = (int) $id;
        $modele = new OrderModel(Flight::db());
        $commande = $modele->find($id, null);

        if ($commande === false) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        Reponse::ok($commande);
    }
}
