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
        $query = $this->pdo->prepare('SELECT id_user, nom_user, email, mdp FROM user WHERE email = ?');
        $query->execute([$email]);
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
