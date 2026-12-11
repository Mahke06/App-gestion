<?php
// php tests/registration-confirmation.php — session et base temporaires.
$root = dirname(__DIR__);
require_once $root . '/app/repositories/UserRepository.php';
require_once $root . '/app/services/RegistrationConfirmation.php';
require_once $root . '/app/services/Validator.php';
function checkRegistration($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
    echo 'OK : ' . $message . PHP_EOL;
}
function refuseRegistration(callable $action, $message) {
    try { $action(); } catch (DomainException $e) { checkRegistration(true, $message); return; }
    throw new RuntimeException($message);
}
$db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$db->exec(file_get_contents($root . '/database/schema.sql'));
$db->exec(file_get_contents($root . '/database/seed.sql'));
$db->exec('PRAGMA foreign_keys=ON');
$repo = new UserRepository($db);
$_SESSION = [];
$values = ['nom_user' => 'Inscription test', 'email' => 'registration@example.com'];
$start = time();
$token = RegistrationConfirmation::prepare($values, 'Registration123!');
checkRegistration((int)$db->query('SELECT COUNT(*) FROM user')->fetchColumn() === 0, 'aucun compte enregistré avant confirmation');
checkRegistration(password_verify('Registration123!', $_SESSION['pending_registration']['password_hash'])
    && !str_contains(serialize($_SESSION), 'Registration123!'), 'mot de passe uniquement conservé sous forme hachée');
checkRegistration($_SESSION['pending_registration']['expires_at'] >= $start + 600
    && $_SESSION['registration_link']['expires_at'] >= $start + 30, 'lien valable dix minutes et fenêtre de trente secondes');
checkRegistration(!RegistrationConfirmation::find('invalide') && !RegistrationConfirmation::find([]), 'jetons invalides refusés');
refuseRegistration(fn() => RegistrationConfirmation::confirm($repo, str_repeat('0', 64)), 'jeton inconnu sans création de compte');
checkRegistration(RegistrationConfirmation::find($token) !== null, 'un jeton invalide ne détruit pas le bon lien');
$_SESSION['registration_link']['expires_at'] = time() - 1;
checkRegistration(RegistrationConfirmation::find($token) !== null, 'fermeture de la fenêtre sans annulation du lien');
$id = RegistrationConfirmation::confirm($repo, $token);
checkRegistration($repo->findById($id)['role'] === 'Utilisateur' && password_verify('Registration123!', $repo->findPasswordById($id)['mdp']), 'compte créé avec mot de passe haché et rôle Utilisateur');
checkRegistration(!isset($_SESSION['pending_registration'], $_SESSION['registration_link']), 'données temporaires retirées après création');
refuseRegistration(fn() => RegistrationConfirmation::confirm($repo, $token), 'jeton consommé non réutilisable');
checkRegistration((int)$db->query('SELECT COUNT(*) FROM user')->fetchColumn() === 1, 'aucun doublon après une seconde confirmation');
$values = ['nom_user' => 'Second compte', 'email' => 'second@example.com'];
$oldToken = RegistrationConfirmation::prepare($values, 'Registration123!');
$newToken = RegistrationConfirmation::prepare($values, 'Registration123!');
checkRegistration(!RegistrationConfirmation::find($oldToken) && RegistrationConfirmation::find($newToken), 'nouvelle demande remplaçant l’ancien lien');
$_SESSION['pending_registration']['expires_at'] = time() - 1;
refuseRegistration(fn() => RegistrationConfirmation::confirm($repo, $newToken), 'lien expiré refusé');
checkRegistration(!isset($_SESSION['pending_registration'], $_SESSION['registration_link']), 'informations expirées supprimées de la session');
checkRegistration((int)$db->query('SELECT COUNT(*) FROM auditlog')->fetchColumn() === 0, 'inscription personnelle absente de l’audit');
$invalid = Validator::validateRegister(['nom_user' => [], 'email' => [], 'password' => []], $repo);
checkRegistration(!$invalid['ok'] && count($invalid['errors']) === 3, 'champs envoyés sous forme de tableau refusés');
checkRegistration(!$db->query('PRAGMA foreign_key_check')->fetch(), 'clés étrangères valides');
