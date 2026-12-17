<?php

class UserModel
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function emailExists($email)
    {
        $query = $this->pdo->prepare('SELECT 1 FROM user WHERE email=?');
        $query->execute([$email]);

        return (bool) $query->fetchColumn();
    }

    public function nameExists($name)
    {
        $query = $this->pdo->prepare('SELECT 1 FROM user WHERE nom_user = ?');
        $query->execute([$name]);

        return (bool) $query->fetchColumn();
    }

    public function findByEmail($email)
    {
        $query = $this->pdo->prepare('SELECT u.id_user, u.id_role, u.nom_user, u.email, u.mdp, r.libelle AS role
            FROM user u
            JOIN roles r ON r.id_role = u.id_role
            WHERE u.email = ? AND u.id_statut=1 AND u.deleted_at IS NULL');
        $query->execute([$email]);

        return $query->fetch();
    }

    public function findById($id)
    {
        $query = $this->pdo->prepare('SELECT u.id_user, u.id_role, u.nom_user, u.email, r.libelle AS role
            FROM user u
            JOIN roles r ON r.id_role = u.id_role
            WHERE u.id_user = ? AND u.id_statut=1 AND u.deleted_at IS NULL');
        $query->execute([$id]);

        return $query->fetch();
    }

    public function findPasswordById($id)
    {
        $query = $this->pdo->prepare('SELECT u.id_user, u.nom_user, u.email, u.mdp, r.libelle AS role
            FROM user u
            JOIN roles r ON r.id_role = u.id_role
            WHERE u.id_user = ? AND u.id_statut=1 AND u.deleted_at IS NULL');
        $query->execute([$id]);

        return $query->fetch();
    }

    public function nomUtilisateurExisteSauf($name, $exceptId)
    {
        $query = $this->pdo->prepare('SELECT 1 FROM user WHERE nom_user = ? AND id_user <> ?');
        $query->execute([$name, $exceptId]);

        return (bool) $query->fetchColumn();
    }

    public function emailExisteSauf($email, $exceptId)
    {
        $query = $this->pdo->prepare('SELECT 1 FROM user WHERE email = ? AND id_user <> ?');
        $query->execute([$email, $exceptId]);

        return (bool) $query->fetchColumn();
    }

    public function updateProfile($id, $name, $email)
    {
        if (!$this->findById($id)) {
            throw new Exception('Ce compte n’existe plus.');
        }

        $query = $this->pdo->prepare('UPDATE user SET nom_user = ?, email = ? WHERE id_user = ?');
        $query->execute([$name, $email, $id]);
    }

    public function updatePassword($id, $hash)
    {
        $query = $this->pdo->prepare('UPDATE user SET mdp = ? WHERE id_user = ?');
        $query->execute([$hash, $id]);
    }

    public function create($name, $email, $hash)
    {
        $role = $this->pdo->query("SELECT id_role FROM roles WHERE libelle = 'Utilisateur' LIMIT 1")->fetchColumn();

        if ($role === false) {
            throw new Exception('Le rôle Utilisateur est absent de la base.');
        }

        $query = $this->pdo->prepare('INSERT INTO user (id_role, nom_user, email, mdp) VALUES (?, ?, ?, ?)');
        $query->execute([$role, $name, $email, $hash]);

        return (int) $this->pdo->lastInsertId();
    }

    public function login($email, $password)
    {
        $user = $this->findByEmail($email);

        if (!$user || !password_verify($password, $user['mdp'])) {
            return false;
        }

        unset($user['mdp']);

        return $user;
    }

    public static function validateRegister(array $input, $repo = null)
    {
        $nomUser = '';
        if (is_string($input['nom_user'] ?? null)) {
            $nomUser = trim($input['nom_user']);
        }

        $email = '';
        if (is_string($input['email'] ?? null)) {
            $email = strtolower(trim($input['email']));
        }

        $values = [
            'nom_user' => $nomUser,
            'email' => $email,
        ];

        $errors = [];
        $password = '';
        if (is_string($input['password'] ?? null)) {
            $password = $input['password'];
        }

        if (mb_strlen($values['nom_user']) < 2 || mb_strlen($values['nom_user']) > 100) {
            $errors['nom_user'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }

        if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 254) {
            $errors['email'] = 'Saisissez une adresse email valide.';
        }

        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors['password'] = 'Le mot de passe doit contenir entre 8 et 72 octets.';
        }

        if ($repo && !isset($errors['email']) && $repo->emailExists($values['email'])) {
            $errors['email'] = 'Cet email est déjà utilisé.';
        }

        if ($repo && !isset($errors['nom_user']) && $repo->nameExists($values['nom_user'])) {
            $errors['nom_user'] = 'Ce nom est déjà utilisé.';
        }

        return [
            'ok' => !$errors,
            'errors' => $errors,
            'values' => $values,
        ];
    }

    public function roles()
    {
        return $this->pdo->query("SELECT id_role,libelle
            FROM roles
            WHERE libelle IN ('Utilisateur','Gestionnaire','Admin')
            ORDER BY id_role")->fetchAll();
    }

    public function listingAdmin(string $search, $roleId, int $page): array
    {
        $where = 'u.id_statut=1 AND u.deleted_at IS NULL';
        $params = [];

        if ($search !== '') {
            $where .= ' AND (u.nom_user LIKE ? OR u.email LIKE ?)';
            $params = ['%' . $search . '%', '%' . $search . '%'];
        }

        if ($roleId) {
            $where .= ' AND u.id_role=?';
            $params[] = $roleId;
        }

        $count = $this->pdo->prepare('SELECT COUNT(*) FROM user u WHERE ' . $where);
        $count->execute($params);

        $total = (int) $count->fetchColumn();
        $pages = max(1, (int) ceil($total / 25));
        $page = min(max(1, $page), $pages);

        $query = $this->pdo->prepare('SELECT u.id_user,u.nom_user,u.email,u.id_role,r.libelle AS role
            FROM user u
            JOIN roles r ON r.id_role=u.id_role
            WHERE ' . $where . '
            ORDER BY u.nom_user COLLATE NOCASE,u.id_user
            LIMIT 25 OFFSET ?');

        foreach ($params as $index => $value) {
            $query->bindValue($index + 1, $value);
        }

        $query->bindValue(count($params) + 1, ($page - 1) * 25, PDO::PARAM_INT);
        $query->execute();

        return [
            'accounts' => $query->fetchAll(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ];
    }

    private function requireAdmin(int $actorId): void
    {
        // Verrou SQLite avant la lecture : les retraits de droits sont immédiats.
        $lock = $this->pdo->prepare('UPDATE user SET id_role=id_role WHERE id_user=?');
        $lock->execute([$actorId]);

        $actor = $this->findById($actorId);

        if (!$actor || $actor['role'] !== 'Admin') {
            throw new Exception('Cette action est réservée à l’administrateur.');
        }
    }

    private function protectLastAdmin(array $account): void
    {
        $adminCount = (int) $this->pdo->query("SELECT COUNT(*)
            FROM user u
            JOIN roles r ON r.id_role=u.id_role
            WHERE r.libelle='Admin' AND u.id_statut=1 AND u.deleted_at IS NULL")->fetchColumn();

        if ($account['role'] === 'Admin' && $adminCount <= 1) {
            throw new Exception('Conservez au moins un administrateur actif.');
        }
    }

    public function saveByAdmin($id, string $name, string $email, int $roleId, ?string $password, int $actorId): int
    {
        return (new AuditLogModel($this->pdo))->transaction(function ($audit) use ($id, $name, $email, $roleId, $password, $actorId) {
            $this->requireAdmin($actorId);

            $before = null;
            if ($id !== null) {
                $before = $this->findById($id);
            }

            if ($id !== null && !$before) {
                throw new Exception('Compte introuvable.');
            }

            $roles = array_column($this->roles(), 'libelle', 'id_role');

            if (!isset($roles[$roleId])) {
                throw new Exception('Choisissez un rôle de la liste.');
            }

            if (mb_strlen($name) < 2 || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
                throw new Exception('Nom ou e-mail invalide.');
            }

            if ($this->nomUtilisateurExisteSauf($name, $id ?? 0) || $this->emailExisteSauf($email, $id ?? 0)) {
                throw new Exception('Ce nom ou cet e-mail est déjà utilisé.');
            }

            if ($before && (int) $before['id_role'] !== $roleId) {
                $this->protectLastAdmin($before);

                if ((int) $id === $actorId) {
                    throw new Exception('Vous ne pouvez pas changer votre propre rôle.');
                }
            }

            if ($id === null) {
                if ($password === null || strlen($password) < 8 || strlen($password) > 72) {
                    throw new Exception('Le mot de passe doit contenir entre 8 et 72 octets.');
                }

                $query = $this->pdo->prepare('INSERT INTO user(id_role,nom_user,email,mdp) VALUES(?,?,?,?)');
                $query->execute([$roleId, $name, $email, password_hash($password, PASSWORD_DEFAULT)]);

                $id = (int) $this->pdo->lastInsertId();

                $audit->enregistrer(AuditLog::creation(
                    $actorId,
                    'le compte « ' . $name . ' » (#' . $id . ')',
                    'Rôle : ' . $roles[$roleId]
                ));
            } else {
                $query = $this->pdo->prepare('UPDATE user SET nom_user=?,email=?,id_role=? WHERE id_user=?');
                $query->execute([$name, $email, $roleId, $id]);

                $details = 'Nom : ' . $before['nom_user'] . ' → ' . $name . ' ; e-mail : ' . $before['email'] . ' → ' . $email;

                if ((int) $before['id_role'] !== $roleId) {
                    $details .= ' ; rôle : ' . $before['role'] . ' → ' . $roles[$roleId];
                }

                $audit->enregistrer(AuditLog::modification($actorId, 'le compte #' . $id, $details));
            }

            return (int) $id;
        });
    }

    public function deleteByAdmin(int $id, int $actorId, ?string $comment): void
    {
        (new AuditLogModel($this->pdo))->transaction(function ($audit) use ($id, $actorId, $comment) {
            $this->requireAdmin($actorId);

            $account = $this->findById($id);

            if (!$account) {
                throw new Exception('Compte introuvable.');
            }

            $this->protectLastAdmin($account);

            if ($id === $actorId) {
                throw new Exception('Vous ne pouvez pas supprimer votre propre compte.');
            }

            $references = [
                ['customer', 'id_user', 'Ce compte ne peut pas être supprimé car un client lui est lié.'],
                ['auditlog', 'id_user', 'Ce compte ne peut pas être supprimé car le journal des actions y fait référence.'],
                ['password_reset', 'id_user', 'Ce compte ne peut pas être supprimé car une réinitialisation de mot de passe y est liée.'],
                ['order_status_history', 'id_user', 'Ce compte ne peut pas être supprimé car l’historique des commandes y fait référence.'],
            ];

            foreach ($references as [$table, $column, $message]) {
                $reference = $this->pdo->prepare("SELECT 1 FROM {$table} WHERE {$column}=? LIMIT 1");
                $reference->execute([$id]);

                if ($reference->fetchColumn()) {
                    throw new Exception($message);
                }
            }

            $query = $this->pdo->prepare('UPDATE user SET id_statut=2,deleted_at=CURRENT_TIMESTAMP
                WHERE id_user=? AND id_statut=1 AND deleted_at IS NULL');
            $query->execute([$id]);

            if ($query->rowCount() !== 1) {
                throw new Exception('Ce compte est déjà supprimé.');
            }

            $audit->enregistrer(AuditLog::suppression(
                $actorId,
                'le compte « ' . $account['nom_user'] . ' » (#' . $id . ')',
                $comment
            ));
        });
    }
}
