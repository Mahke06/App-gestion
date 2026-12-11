<?php
class UserRepository {
    private $pdo;

    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function emailExists($email) {
        return $this->findByEmail($email) !== false;
    }

    public function nameExists($name) {
        $query = $this->pdo->prepare('SELECT 1 FROM user WHERE nom_user = ?');
        $query->execute([$name]);
        return (bool)$query->fetchColumn();
    }

    public function findByEmail($email) {
        $query = $this->pdo->prepare('SELECT u.id_user, u.id_role, u.nom_user, u.email, u.mdp, r.libelle AS role FROM user u JOIN roles r ON r.id_role = u.id_role WHERE u.email = ?');
        $query->execute([$email]);
        return $query->fetch();
    }

    public function findById($id) {
        $query = $this->pdo->prepare('SELECT u.id_user, u.id_role, u.nom_user, u.email, r.libelle AS role FROM user u JOIN roles r ON r.id_role = u.id_role WHERE u.id_user = ?');
        $query->execute([$id]);
        return $query->fetch();
    }

    public function findPasswordById($id) {
        $query = $this->pdo->prepare('SELECT u.id_user, u.nom_user, u.email, u.mdp, r.libelle AS role
            FROM user u JOIN roles r ON r.id_role = u.id_role WHERE u.id_user = ?');
        $query->execute([$id]);
        return $query->fetch();
    }

    public function nomUtilisateurExisteSauf($name, $exceptId) {
        $query = $this->pdo->prepare('SELECT 1 FROM user WHERE nom_user = ? AND id_user <> ?');
        $query->execute([$name, $exceptId]);
        return (bool)$query->fetchColumn();
    }

    public function emailExisteSauf($email, $exceptId) {
        $query = $this->pdo->prepare('SELECT 1 FROM user WHERE email = ? AND id_user <> ?');
        $query->execute([$email, $exceptId]);
        return (bool)$query->fetchColumn();
    }

    public function updateProfile($id, $name, $email) {
        (new AuditLogRepository($this->pdo))->transaction(function ($audit) use ($id, $name, $email) {
            $before = $this->findById($id);
            if (!$before) throw new DomainException('Ce compte n’existe plus.');
            $query = $this->pdo->prepare('UPDATE user SET nom_user = ?, email = ? WHERE id_user = ?');
            $query->execute([$name, $email, $id]);
            $audit->enregistrer(AuditLog::modification((int)$id, 'son profil', 'Nom : ' . $before['nom_user'] . ' → ' . $name . ' ; e-mail : ' . $before['email'] . ' → ' . $email));
        });
    }

    public function updatePassword($id, $hash) {
        (new AuditLogRepository($this->pdo))->transaction(function ($audit) use ($id, $hash) {
            $query = $this->pdo->prepare('UPDATE user SET mdp = ? WHERE id_user = ?');
            $query->execute([$hash, $id]);
            // Aucun mot de passe ni hash n'est écrit dans le journal.
            $audit->enregistrer(new AuditLog((int)$id, 'A changé son mot de passe'));
        });
    }

    public function create($name, $email, $hash) {
        return (new AuditLogRepository($this->pdo))->transaction(function ($audit) use ($name, $email, $hash) {
            $role = $this->pdo->query("SELECT id_role FROM roles WHERE libelle = 'Utilisateur' LIMIT 1")->fetchColumn();
            if ($role === false) throw new RuntimeException('Le rôle Utilisateur est absent de la base.');
            $query = $this->pdo->prepare('INSERT INTO user (id_role, nom_user, email, mdp) VALUES (?, ?, ?, ?)');
            $query->execute([$role, $name, $email, $hash]);
            $id = (int)$this->pdo->lastInsertId();
            $audit->enregistrer(AuditLog::creation($id, 'son compte « ' . $name . ' » (#' . $id . ')'));
            return $id;
        });
    }
}
