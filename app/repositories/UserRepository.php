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
        if (!$this->findById($id)) throw new DomainException('Ce compte n’existe plus.');
        $query = $this->pdo->prepare('UPDATE user SET nom_user = ?, email = ? WHERE id_user = ?');
        $query->execute([$name, $email, $id]);
    }

    public function updatePassword($id, $hash) {
        $query = $this->pdo->prepare('UPDATE user SET mdp = ? WHERE id_user = ?');
        $query->execute([$hash, $id]);
    }

    public function create($name, $email, $hash) {
        $role = $this->pdo->query("SELECT id_role FROM roles WHERE libelle = 'Utilisateur' LIMIT 1")->fetchColumn();
        if ($role === false) throw new RuntimeException('Le rôle Utilisateur est absent de la base.');
        $query = $this->pdo->prepare('INSERT INTO user (id_role, nom_user, email, mdp) VALUES (?, ?, ?, ?)');
        $query->execute([$role, $name, $email, $hash]);
        return (int)$this->pdo->lastInsertId();
    }
}
