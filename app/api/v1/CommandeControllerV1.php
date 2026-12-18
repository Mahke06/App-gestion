<?php

class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = new OrderModel(Flight::db());
        $commandes = $liste->listing(null, 1)['orders'];
        Reponse::ok(array_map([CommandePresenterV1::class, 'presenter'], $commandes));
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

    public static function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }
        try {
            $modele = new OrderModel(Flight::db());
            $resultat = $modele->creerPourApi($data);
            $id = $resultat['id'];
            Flight::response()->header('Location', "/api/v1/commandes/$id");
            Reponse::ok(['id_order' => $id, 'total' => $resultat['total']], 201);
        } catch (InvalidArgumentException $e) {
            Reponse::erreur($e->getMessage(), 400);
        } catch (PDOException $e) {
            throw $e;
        } catch (Exception $e) {
            Reponse::erreur($e->getMessage(), 400);
        }
    }

    public static function modifier($id): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        try {
            $modele = new OrderModel(Flight::db());
            if (!$modele->modifierPourApi((int) $id, $data)) {
                Reponse::erreur('Commande introuvable', 404);
                return;
            }
            Reponse::ok($modele->find((int) $id, null));
        } catch (InvalidArgumentException $e) {
            Reponse::erreur($e->getMessage(), 400);
        } catch (PDOException $e) {
            throw $e;
        } catch (Exception $e) {
            Reponse::erreur($e->getMessage(), 400);
        }
    }

    public static function supprimer($id): void
    {
        $modele = new OrderModel(Flight::db());
        try {
            if (!$modele->supprimerPourApi((int) $id)) {
                Reponse::erreur('Commande introuvable', 404);
                return;
            }
        } catch (PDOException $e) {
            throw $e;
        } catch (Exception $e) {
            Reponse::erreur($e->getMessage(), 400);
            return;
        }

        Flight::response()->status(204);
    }
}
