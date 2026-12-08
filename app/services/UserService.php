<?php
class UserService {
    private $repo;

    public function __construct(UserRepository $repo) { $this->repo = $repo; }

    public function register(array $values, $plainPassword) {
        return $this->repo->create(
            $values['nom_user'], $values['email'], password_hash($plainPassword, PASSWORD_DEFAULT)
        );
    }

    public function login($email, $password) {
        $user = $this->repo->findByEmail($email);
        if (!$user || !password_verify($password, $user['mdp'])) {
            return false;
        }
        unset($user['mdp']);
        return $user;
    }
}
