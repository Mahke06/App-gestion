<?php
$root = dirname(__DIR__);
foreach ([
    'entities/AuditLog',
    'repositories/AuditLogRepository',
    'repositories/UserRepository',
    'repositories/PasswordResetRepository',
    'services/PasswordResetService',
] as $file) {
    require_once $root . '/app/' . $file . '.php';
}

function assertPasswordReset(bool $condition, string $message): void {
    if (!$condition) throw new RuntimeException($message);
    echo 'OK : ' . $message . PHP_EOL;
}

function rejectPasswordReset(callable $action, string $message): void {
    try {
        $action();
    } catch (DomainException $e) {
        assertPasswordReset(true, $message);
        return;
    }
    throw new RuntimeException($message);
}

function tokenFromResetLink(?array $link): ?string {
    if ($link === null) return null;
    parse_str((string)parse_url($link['url'], PHP_URL_QUERY), $query);
    return is_string($query['token'] ?? null) ? $query['token'] : null;
}

$db = new PDO('sqlite::memory:', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$db->exec(file_get_contents($root . '/database/schema.sql'));
$db->exec(file_get_contents($root . '/database/seed.sql'));
$db->exec('PRAGMA foreign_keys = ON');

$users = new UserRepository($db);
$idUser = $users->create('Compte test reset', 'reset@example.com', password_hash('AncienMotDePasse1', PASSWORD_DEFAULT));
$service = new PasswordResetService($db);

assertPasswordReset($service->demanderReinitialisation('unknown@example.com') === null, 'aucun lien pour un compte inconnu');

$firstLink = $service->demanderReinitialisation('reset@example.com');
$firstToken = tokenFromResetLink($firstLink);
assertPasswordReset(is_string($firstToken), 'lien généré pour un compte existant');
assertPasswordReset(str_starts_with($firstLink['url'], '/reset-password?token='), 'lien relatif à la page de nouveau mot de passe');

$row = $db->query('SELECT token_hash, expires_at FROM password_reset')->fetch();
assertPasswordReset($row['token_hash'] === hash('sha256', $firstToken), 'jeton stocké sous forme hachée');
assertPasswordReset($row['token_hash'] !== $firstToken, 'jeton en clair absent de la base');
$remainingSeconds = strtotime($row['expires_at'] . ' UTC') - time();
assertPasswordReset($remainingSeconds > 0 && $remainingSeconds <= PasswordResetService::DUREE_JETON, 'jeton expirant après 30 secondes');
assertPasswordReset($service->jetonValide($firstToken), 'jeton valide reconnu');
assertPasswordReset($service->demanderReinitialisation('reset@example.com') === null, 'demande rapprochée limitée');

$ageLastRequest = $db->prepare(
    'UPDATE password_reset SET created_at = ? WHERE id_reset = (SELECT MAX(id_reset) FROM password_reset)'
);
$ageLastRequest->execute([gmdate('Y-m-d H:i:s', time() - PasswordResetService::FENETRE_LIMITE - 1)]);
$secondLink = $service->demanderReinitialisation('reset@example.com');
$secondToken = tokenFromResetLink($secondLink);
assertPasswordReset(is_string($secondToken), 'nouvelle demande autorisée après 30 secondes');
assertPasswordReset(!$service->jetonValide($firstToken), 'nouvelle demande invalide le lien précédent');

$service->reinitialiserMotDePasse($secondToken, 'NouveauMotDePasse1');
assertPasswordReset(
    password_verify('NouveauMotDePasse1', $users->findPasswordById($idUser)['mdp']),
    'nouveau mot de passe enregistré haché'
);
assertPasswordReset(!$service->jetonValide($secondToken), 'jeton invalidé après utilisation');
rejectPasswordReset(
    fn() => $service->reinitialiserMotDePasse($secondToken, 'AutreMotDePasse1'),
    'jeton utilisé non réutilisable'
);

$expiredToken = (new PasswordResetRepository($db))->creerJeton($idUser, PasswordResetService::DUREE_JETON);
$expireToken = $db->prepare('UPDATE password_reset SET expires_at = ? WHERE token_hash = ?');
$expireToken->execute([gmdate('Y-m-d H:i:s', time() - 1), hash('sha256', $expiredToken)]);
assertPasswordReset(!$service->jetonValide($expiredToken), 'jeton expiré refusé');
rejectPasswordReset(
    fn() => $service->reinitialiserMotDePasse($expiredToken, 'AutreMotDePasse1'),
    'jeton expiré ne modifie pas le mot de passe'
);
$service->reinitialiserMotDePasse($expiredToken, 'MotDePasseGrace123!', true);
assertPasswordReset(
    password_verify('MotDePasseGrace123!', $users->findPasswordById($idUser)['mdp']),
    'jeton ouvert avant expiration utilisable pendant la fenêtre du formulaire'
);

$audit = json_encode($db->query('SELECT activite, commentaire FROM auditlog')->fetchAll(), JSON_UNESCAPED_UNICODE);
assertPasswordReset(
    str_contains($audit, 'réinitialisé son mot de passe')
        && !str_contains($audit, $secondToken)
        && !str_contains($audit, 'NouveauMotDePasse1'),
    'journal sans mot de passe ni jeton'
);
assertPasswordReset(!$db->query('PRAGMA foreign_key_check')->fetch(), 'clés étrangères valides');
echo PHP_EOL . 'Tous les tests du mot de passe oublié sont passés.' . PHP_EOL;
