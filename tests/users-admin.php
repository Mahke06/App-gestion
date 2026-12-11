<?php
// php tests/users-admin.php — base temporaire uniquement.
$root = dirname(__DIR__);
foreach (['entities/AuditLog', 'repositories/AuditLogRepository', 'repositories/UserRepository', 'repositories/ProductRepository', 'repositories/OrderRepository'] as $file) require_once $root . '/app/' . $file . '.php';
function checkAccount($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
    echo 'OK : ' . $message . PHP_EOL;
}
function refuseAccount(callable $action, $message) {
    try { $action(); } catch (DomainException $e) { checkAccount(true, $message); return; }
    throw new RuntimeException($message);
}
$db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$db->exec('PRAGMA foreign_keys=ON');
$db->exec(file_get_contents($root . '/database/schema.sql'));
$db->exec(file_get_contents($root . '/database/seed.sql'));
$db->exec("INSERT INTO user(id_role,nom_user,email,mdp) VALUES(3,'Admin initial','admin@example.com','unused'),(2,'Gestionnaire','manager@example.com','unused')");
$repo = new UserRepository($db);
$id = $repo->saveByAdmin(null, 'Client créé', 'buyer@example.com', 1, 'PasswordTest123!', 1);
checkAccount($repo->findById($id)['role'] === 'Utilisateur', 'création de compte avec rôle choisi');
checkAccount(password_verify('PasswordTest123!', $repo->findPasswordById($id)['mdp']), 'mot de passe haché à la création');
checkAccount(!str_contains($db->query('SELECT commentaire FROM auditlog ORDER BY id_auditlog DESC LIMIT 1')->fetchColumn(), 'PasswordTest123!'), 'aucun mot de passe dans l’audit');
refuseAccount(fn() => $repo->saveByAdmin(null, 'Intrus', 'intrus@example.com', 3, 'PasswordTest123!', 2), 'création de compte réservée à l’admin même au niveau du dépôt');
refuseAccount(fn() => $repo->saveByAdmin($id, 'Client créé', 'buyer@example.com', 3, null, $id), 'utilisateur incapable de s’attribuer un rôle');
refuseAccount(fn() => $repo->saveByAdmin($id, 'Client créé', 'buyer@example.com', 999, null, 1), 'rôle inexistant refusé');
refuseAccount(fn() => $repo->saveByAdmin(null, 'Client créé', 'other@example.com', 1, 'PasswordTest123!', 1), 'nom déjà utilisé refusé');
refuseAccount(fn() => $repo->saveByAdmin(null, 'Autre client', 'buyer@example.com', 1, 'PasswordTest123!', 1), 'e-mail déjà utilisé refusé');
refuseAccount(fn() => $repo->saveByAdmin(null, 'Autre client', 'other@example.com', 1, 'short', 1), 'mot de passe trop court refusé');
$hash = $repo->findPasswordById($id)['mdp'];
$repo->saveByAdmin($id, 'Client modifié', 'updated@example.com', 2, null, 1);
checkAccount($repo->findById($id)['role'] === 'Gestionnaire' && $repo->findPasswordById($id)['mdp'] === $hash, 'modification du rôle et des informations sans remplacer le mot de passe');
checkAccount(str_contains($db->query('SELECT commentaire FROM auditlog ORDER BY id_auditlog DESC LIMIT 1')->fetchColumn(), 'rôle : Utilisateur → Gestionnaire'), 'changement de rôle enregistré avec son auteur');
refuseAccount(fn() => $repo->saveByAdmin(1, 'Admin initial', 'admin@example.com', 1, null, 1), 'dernier administrateur protégé contre le retrait de rôle');
refuseAccount(fn() => $repo->deleteByAdmin(1, 1, null), 'dernier administrateur protégé contre la suppression');
$secondAdmin = $repo->saveByAdmin(null, 'Second admin', 'admin2@example.com', 3, 'PasswordTest123!', 1);
refuseAccount(fn() => $repo->deleteByAdmin(1, 1, null), 'suppression de son propre compte refusée');
refuseAccount(fn() => $repo->saveByAdmin(1, 'Admin initial', 'admin@example.com', 1, null, 1), 'modification de son propre rôle refusée');
$repo->saveByAdmin($secondAdmin, 'Second admin', 'admin2@example.com', 2, null, 1);
refuseAccount(fn() => $repo->deleteByAdmin($id, $secondAdmin, null), 'ancien administrateur sans droits après rétrogradation');
$repo->saveByAdmin($id, 'Client modifié', 'updated@example.com', 1, null, 1);
$orders = new OrderRepository($db);
$orderId = $orders->createFromCart(['id_user' => $id, 'nom_user' => 'Client modifié', 'role' => 'Utilisateur'], [1 => 1])['id'];
$repo->deleteByAdmin($id, 1, 'Compte fermé');
$row = $db->query('SELECT deleted_at,id_statut FROM user WHERE id_user=' . $id)->fetch();
checkAccount($row['id_statut'] === 2 && $row['deleted_at'], 'suppression logique du compte avec date et statut');
checkAccount(!$repo->findById($id) && !$repo->findByEmail('updated@example.com') && !$repo->findPasswordById($id), 'compte supprimé refusé à la connexion et au contrôle de session');
checkAccount($repo->emailExists('updated@example.com'), 'e-mail du compte supprimé conservé pour éviter les collisions');
checkAccount($orders->find($orderId, null)['id_order'] === $orderId, 'commandes conservées après suppression du compte');
checkAccount($repo->listingAdmin('Client modifié', null, 1)['total'] === 0, 'compte supprimé absent de la liste');
checkAccount($repo->listingAdmin('admin', 2, 1)['total'] === 1, 'recherche et filtre par rôle combinés');
refuseAccount(fn() => $repo->deleteByAdmin($id, 1, null), 'double suppression refusée');
$db->exec("CREATE TEMP TRIGGER reject_user_audit BEFORE INSERT ON auditlog BEGIN SELECT RAISE(ABORT,'audit indisponible'); END");
try { $repo->saveByAdmin(2, 'Gestionnaire', 'manager@example.com', 3, null, 1); throw new RuntimeException('Modification non annulée'); } catch (PDOException $e) {}
checkAccount($repo->findById(2)['role'] === 'Gestionnaire', 'échec du journal : changement de rôle annulé');
checkAccount(!$db->query('PRAGMA foreign_key_check')->fetch(), 'clés étrangères valides');
