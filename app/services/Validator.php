<?php
class Validator {
    public static function validateRegister(array $input, UserRepository $repo = null) {
        $values = [
            'nom_user' => trim((string)($input['nom_user'] ?? '')),
            'email' => strtolower(trim((string)($input['email'] ?? ''))),
        ];
        $errors = [];
        $password = (string)($input['password'] ?? '');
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
        return ['ok' => !$errors, 'errors' => $errors, 'values' => $values];
    }
}
