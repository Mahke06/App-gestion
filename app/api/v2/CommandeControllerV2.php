<?php

class CommandeControllerV2
{
    public static function lister(): void
    {
        $query = Flight::request()->query;
        $page = max(1, (int) ($query->page ?? 1));
        $limite = max(1, min(100, (int) ($query->limite ?? 10)));
        $statut = $query->statut ?? null;
        $statut = is_string($statut) && $statut !== '' ? $statut : null;

        $modele = new OrderModel(Flight::db());
        $commandes = $modele->listerPourApi($statut, $limite, ($page - 1) * $limite);
        $commandes = array_map([CommandePresenterV2::class, 'presenter'], $commandes);

        Reponse::ok([
            'data' => $commandes,
            'meta' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $modele->compter($statut),
            ],
        ]);
    }

    public static function lire($id): void
    {
        $modele = new OrderModel(Flight::db());
        $commande = $modele->find((int) $id, null);

        if ($commande === false) {
            self::erreur('NOT_FOUND', 'Commande introuvable', 404);
            return;
        }

        Reponse::ok([
            'data' => CommandePresenterV2::presenter($commande),
            'meta' => (object) [],
        ]);
    }

    public static function creer(): void
    {
        $data = self::lireCorps();
        if ($data === null) {
            return;
        }

        $erreurs = OrderModel::valider($data);
        if ($erreurs) {
            self::erreur('VALIDATION', 'Les données envoyées sont invalides.', 400, $erreurs);
            return;
        }

        try {
            $modele = new OrderModel(Flight::db());
            $creation = $modele->creerPourApi($data);
            $id = (int) $creation['id'];
            Flight::response()->header('Location', "/api/v2/commandes/$id");
            Reponse::ok([
                'data' => CommandePresenterV2::presenter($modele->find($id, null)),
                'meta' => (object) [],
            ], 201);
        } catch (InvalidArgumentException $e) {
            self::erreur('VALIDATION', $e->getMessage(), 400, ['requete' => $e->getMessage()]);
        } catch (PDOException $e) {
            throw $e;
        } catch (Exception $e) {
            self::erreur('VALIDATION', $e->getMessage(), 400, ['requete' => $e->getMessage()]);
        }
    }

    public static function modifier($id): void
    {
        $modele = new OrderModel(Flight::db());
        if ($modele->find((int) $id, null) === false) {
            self::erreur('NOT_FOUND', 'Commande introuvable', 404);
            return;
        }

        $data = self::lireCorps();
        if ($data === null) {
            return;
        }

        $erreurs = OrderModel::valider($data);
        if ($erreurs) {
            self::erreur('VALIDATION', 'Les données envoyées sont invalides.', 400, $erreurs);
            return;
        }

        try {
            $modele->modifierPourApi((int) $id, $data);
            Reponse::ok([
                'data' => CommandePresenterV2::presenter($modele->find((int) $id, null)),
                'meta' => (object) [],
            ]);
        } catch (InvalidArgumentException $e) {
            self::erreur('VALIDATION', $e->getMessage(), 400, ['requete' => $e->getMessage()]);
        } catch (PDOException $e) {
            throw $e;
        } catch (Exception $e) {
            self::erreur('VALIDATION', $e->getMessage(), 400, ['requete' => $e->getMessage()]);
        }
    }

    public static function supprimer($id): void
    {
        $modele = new OrderModel(Flight::db());
        try {
            if (!$modele->supprimerPourApi((int) $id)) {
                self::erreur('NOT_FOUND', 'Commande introuvable', 404);
                return;
            }
        } catch (PDOException $e) {
            throw $e;
        } catch (Exception $e) {
            self::erreur('INVALID_OPERATION', $e->getMessage(), 400, []);
            return;
        }

        Flight::response()->status(204);
    }

    private static function lireCorps(): ?array
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            self::erreur('INVALID_JSON', 'Corps JSON invalide.', 400, []);
            return null;
        }

        return $data;
    }

    private static function erreur(string $code, string $message, int $httpCode, array $champs = []): void
    {
        Reponse::ok([
            'erreur' => [
                'code' => $code,
                'message' => $message,
                'champs' => (object) $champs,
            ],
        ], $httpCode);
    }
}
