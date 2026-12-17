<?php

class PasswordResetModel
{
    public const DUREE_JETON = 30;
    public const FENETRE_LIMITE = 30;
    public const MAX_DEMANDES = 1;
    public const DUREE_FORMULAIRE = 300;

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function compterDemandesDepuis(int $idUser, string $depuis): int
    {
        $query = $this->pdo->prepare(
            'SELECT COUNT(*)
             FROM password_reset
             WHERE id_user = ? AND created_at > ?'
        );
        $query->execute([$idUser, $depuis]);

        return (int) $query->fetchColumn();
    }

    public function creerJeton(int $idUser, int $dureeSecondes): string
    {
        $token = bin2hex(random_bytes(32));
        $date = gmdate('Y-m-d H:i:s');

        $this->pdo->beginTransaction();

        try {
            $query = $this->pdo->prepare(
                'UPDATE password_reset
                 SET used_at = ?
                 WHERE id_user = ? AND used_at IS NULL'
            );
            $query->execute([$date, $idUser]);

            $query = $this->pdo->prepare(
                'INSERT INTO password_reset (id_user, token_hash, expires_at, created_at)
                 VALUES (?, ?, ?, ?)'
            );
            $query->execute([
                $idUser,
                hash('sha256', $token),
                gmdate('Y-m-d H:i:s', time() + $dureeSecondes),
                $date,
            ]);

            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }

        return $token;
    }

    public function trouverValide(string $token): ?array
    {
        if (!preg_match('/^[a-f0-9]{64}$/D', $token)) {
            return null;
        }

        $query = $this->pdo->prepare('SELECT pr.id_reset, pr.id_user
            FROM password_reset pr
            JOIN user u ON u.id_user = pr.id_user
            WHERE pr.token_hash = ?
              AND pr.used_at IS NULL
              AND pr.expires_at > ?
              AND u.id_statut = 1
              AND u.deleted_at IS NULL
            LIMIT 1');

        $query->execute([
            hash('sha256', $token),
            gmdate('Y-m-d H:i:s'),
        ]);

        $row = $query->fetch();

        if ($row) {
            return $row;
        }

        return null;
    }

    public function demanderReinitialisation(string $email): ?array
    {
        $users = new UserModel($this->pdo);
        $user = $users->findByEmail(strtolower(trim($email)));

        if (!$user) {
            return null;
        }

        $since = gmdate('Y-m-d H:i:s', time() - self::FENETRE_LIMITE);
        $nombreDemandes = $this->compterDemandesDepuis((int) $user['id_user'], $since);

        if ($nombreDemandes >= self::MAX_DEMANDES) {
            return null;
        }

        $token = $this->creerJeton((int) $user['id_user'], self::DUREE_JETON);

        return [
            'url' => '/reset-password?token=' . rawurlencode($token),
            'expires_at' => time() + self::DUREE_JETON,
        ];
    }

    public function jetonValide(string $token): bool
    {
        if ($this->trouverValide($token) !== null) {
            return true;
        }

        return false;
    }

    public function reinitialiser(string $token, string $hashMotDePasse, bool $formulaireOuvertAvantExpiration = false): void
    {
        if (!preg_match('/^[a-f0-9]{64}$/D', $token)) {
            throw new Exception('Ce lien de réinitialisation est invalide ou expiré.');
        }

        $date = gmdate('Y-m-d H:i:s');
        $this->pdo->beginTransaction();

        try {
            $expirationCondition = 'pr.expires_at > ?';
            if ($formulaireOuvertAvantExpiration) {
                $expirationCondition = '1 = 1';
            }

            $parameters = [hash('sha256', $token)];
            if (!$formulaireOuvertAvantExpiration) {
                $parameters[] = $date;
            }

            $query = $this->pdo->prepare('SELECT pr.id_reset, pr.id_user
                FROM password_reset pr
                JOIN user u ON u.id_user = pr.id_user
                WHERE pr.token_hash = ?
                  AND pr.used_at IS NULL
                  AND ' . $expirationCondition . '
                  AND u.id_statut = 1
                  AND u.deleted_at IS NULL
                LIMIT 1');
            $query->execute($parameters);

            $reset = $query->fetch();

            if (!$reset) {
                throw new Exception('Ce lien de réinitialisation est invalide ou expiré.');
            }

            $expirationCondition = 'expires_at > ?';
            if ($formulaireOuvertAvantExpiration) {
                $expirationCondition = '1 = 1';
            }

            $parameters = [$date, $reset['id_reset']];
            if (!$formulaireOuvertAvantExpiration) {
                $parameters[] = $date;
            }

            $query = $this->pdo->prepare(
                'UPDATE password_reset
                 SET used_at = ?
                 WHERE id_reset = ?
                   AND used_at IS NULL
                   AND ' . $expirationCondition
            );
            $query->execute($parameters);

            if ($query->rowCount() !== 1) {
                throw new Exception('Ce lien de réinitialisation est invalide ou expiré.');
            }

            $query = $this->pdo->prepare('UPDATE user SET mdp = ? WHERE id_user = ?');
            $query->execute([$hashMotDePasse, $reset['id_user']]);

            $query = $this->pdo->prepare(
                'UPDATE password_reset
                 SET used_at = ?
                 WHERE id_user = ? AND used_at IS NULL'
            );
            $query->execute([$date, $reset['id_user']]);

            (new AuditLogModel($this->pdo))->enregistrer(
                new AuditLog((int) $reset['id_user'], 'A réinitialisé son mot de passe')
            );

            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}
