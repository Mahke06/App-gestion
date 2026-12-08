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

    public function create($name, $email, $hash) {
        $role = $this->pdo->query("SELECT id_role FROM roles WHERE libelle = 'Utilisateur' LIMIT 1")->fetchColumn();
        if ($role === false) {
            throw new RuntimeException('Le rôle Utilisateur est absent de la base.');
        }
        $query = $this->pdo->prepare('INSERT INTO user (id_role, nom_user, email, mdp) VALUES (?, ?, ?, ?)');
        $query->execute([$role, $name, $email, $hash]);
        return $this->pdo->lastInsertId();
    }
}
