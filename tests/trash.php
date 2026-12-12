<?php
$root = dirname(__DIR__);
foreach ([
    'entities/AuditLog',
    'repositories/AuditLogRepository',
    'repositories/TrashRepository',
] as $file) {
    require_once $root . '/app/' . $file . '.php';
}

function assertTrash(bool $condition, string $message): void {
    if (!$condition) throw new RuntimeException($message);
    echo 'OK : ' . $message . PHP_EOL;
}

function refuseTrash(callable $action, string $message): void {
    try {
        $action();
    } catch (DomainException $e) {
        assertTrash(true, $message);
        return;
    }
    throw new RuntimeException($message);
}

$db = new PDO('sqlite::memory:', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$db->exec(file_get_contents($root . '/database/schema.sql'));
$db->exec(file_get_contents($root . '/database/seed.sql'));
$db->exec('PRAGMA foreign_keys = ON');

$db->exec("INSERT INTO user(id_role, nom_user, email, mdp)
    VALUES (2, 'Gestionnaire corbeille', 'manager-trash@example.com', 'unused'),
           (3, 'Admin corbeille', 'admin-trash@example.com', 'unused'),
           (1, 'Compte à restaurer', 'restore-trash@example.com', 'unused'),
           (1, 'Compte à supprimer', 'purge-trash@example.com', 'unused')");
$managerId = (int)$db->query("SELECT id_user FROM user WHERE email='manager-trash@example.com'")->fetchColumn();
$adminId = (int)$db->query("SELECT id_user FROM user WHERE email='admin-trash@example.com'")->fetchColumn();
$restoreUserId = (int)$db->query("SELECT id_user FROM user WHERE email='restore-trash@example.com'")->fetchColumn();
$purgeUserId = (int)$db->query("SELECT id_user FROM user WHERE email='purge-trash@example.com'")->fetchColumn();

$db->exec("INSERT INTO category(nom_category) VALUES ('Catégorie corbeille')");
$categoryId = (int)$db->lastInsertId();
$db->exec("INSERT INTO platforme(nom_platforme) VALUES ('Plateforme corbeille')");
$platformId = (int)$db->lastInsertId();
$db->prepare('INSERT INTO product(nom_product,id_category,prix,id_platforme,deleted_at,id_statut) VALUES (?,?,?,?,CURRENT_TIMESTAMP,2)')
    ->execute(['Jeu corbeille', $categoryId, 20, $platformId]);
$productId = (int)$db->lastInsertId();
$db->prepare('INSERT INTO stock(id_product,quantite) VALUES (?,?)')->execute([$productId, 5]);
$db->prepare('UPDATE category SET deleted_at=CURRENT_TIMESTAMP,id_statut=2 WHERE id_category=?')->execute([$categoryId]);
$db->prepare('UPDATE platforme SET deleted_at=CURRENT_TIMESTAMP,id_statut=2 WHERE id_platforme=?')->execute([$platformId]);

$db->prepare('INSERT INTO customer(id_user,nom_customer,deleted_at,id_statut) VALUES (?,?,CURRENT_TIMESTAMP,2)')
    ->execute([$restoreUserId, 'Client corbeille']);
$customerId = (int)$db->lastInsertId();
$db->prepare('UPDATE user SET deleted_at=CURRENT_TIMESTAMP,id_statut=2 WHERE id_user=?')->execute([$restoreUserId]);
$db->prepare('UPDATE user SET deleted_at=CURRENT_TIMESTAMP,id_statut=2 WHERE id_user=?')->execute([$purgeUserId]);

$repo = new TrashRepository($db);
$managerItems = $repo->listing(false);
assertTrash(count(array_filter($managerItems, fn($item) => $item['type'] === 'compte')) === 0, 'les comptes masqués aux gestionnaires');
assertTrash(count($repo->listing(true)) === count($managerItems) + 2, 'la corbeille admin inclut les comptes supprimés');
refuseTrash(
    fn() => $repo->restaurer('compte', $restoreUserId, $managerId),
    'restauration de compte réservée à l’administrateur'
);
refuseTrash(
    fn() => $repo->supprimerDefinitivement('jeu', $productId, $managerId),
    'suppression définitive refusée au gestionnaire'
);
refuseTrash(
    fn() => $repo->restaurer('jeu', $productId, $managerId),
    'jeu non restauré avant sa catégorie et sa plateforme'
);
$repo->restaurer('categorie', $categoryId, $managerId);
$repo->restaurer('plateforme', $platformId, $managerId);
$repo->restaurer('jeu', $productId, $managerId);
assertTrash(
    (int)$db->query('SELECT id_statut FROM product WHERE id_product=' . $productId)->fetchColumn() === 1,
    'restauration réactive le jeu'
);
refuseTrash(
    fn() => $repo->restaurer('client', $customerId, $managerId),
    'client non restauré avant son compte associé'
);
$repo->restaurer('compte', $restoreUserId, $adminId);
$repo->restaurer('client', $customerId, $managerId);
assertTrash(
    (int)$db->query('SELECT id_statut FROM customer WHERE id_customer=' . $customerId)->fetchColumn() === 1,
    'restauration réactive le client après le compte associé'
);

$db->exec("INSERT INTO customer(id_user,nom_customer) VALUES ($adminId,'Client commandes')");
$orderCustomer = (int)$db->lastInsertId();
$db->exec("INSERT INTO orders(id_customer,id_statut) VALUES ($orderCustomer,1)");
$orderId = (int)$db->lastInsertId();
$db->exec("INSERT INTO orderline(id_order,id_product,qte,prix_unitaire) VALUES ($orderId,$productId,1,20)");
$db->prepare('UPDATE product SET deleted_at=CURRENT_TIMESTAMP,id_statut=2 WHERE id_product=?')->execute([$productId]);
refuseTrash(
    fn() => $repo->supprimerDefinitivement('jeu', $productId, $adminId),
    'suppression définitive d’un jeu commandé refusée'
);
$repo->restaurer('jeu', $productId, $adminId);

$db->exec("INSERT INTO category(nom_category,deleted_at,id_statut) VALUES ('Catégorie liée',CURRENT_TIMESTAMP,2)");
$linkedCategoryId = (int)$db->lastInsertId();
$db->prepare('UPDATE product SET deleted_at=CURRENT_TIMESTAMP,id_statut=2 WHERE id_product=?')->execute([$productId]);
$db->prepare('UPDATE category SET deleted_at=CURRENT_TIMESTAMP,id_statut=2 WHERE id_category=?')->execute([$categoryId]);
refuseTrash(
    fn() => $repo->supprimerDefinitivement('categorie', $categoryId, $adminId),
    'suppression définitive d’une catégorie référencée refusée'
);
$repo->supprimerDefinitivement('categorie', $linkedCategoryId, $adminId);
$db->exec("INSERT INTO product(nom_product,id_category,prix,id_platforme,deleted_at,id_statut)
    VALUES ('Jeu sans commande',1,20,1,CURRENT_TIMESTAMP,2)");
$unreferencedProductId = (int)$db->lastInsertId();
$db->prepare('INSERT INTO stock(id_product,quantite) VALUES (?,?)')->execute([$unreferencedProductId, 5]);
$repo->supprimerDefinitivement('jeu', $unreferencedProductId, $adminId);
assertTrash(
    $db->query('SELECT 1 FROM product WHERE id_product=' . $unreferencedProductId)->fetchColumn() === false
        && $db->query('SELECT 1 FROM stock WHERE id_product=' . $unreferencedProductId)->fetchColumn() === false,
    'jeu sans commande supprimé définitivement avec son stock'
);

$repo->supprimerDefinitivement('compte', $purgeUserId, $adminId);
assertTrash(
    $db->query('SELECT 1 FROM user WHERE id_user=' . $purgeUserId)->fetchColumn() === false,
    'compte sans données liées supprimé définitivement par admin'
);
assertTrash(
    (int)$db->query("SELECT COUNT(*) FROM auditlog WHERE activite LIKE 'A restauré %' OR activite LIKE 'A supprimé définitivement %'")->fetchColumn() >= 8,
    'restaurations et suppressions définitives journalisées'
);
assertTrash(!$db->query('PRAGMA foreign_key_check')->fetch(), 'clés étrangères valides après les actions de corbeille');
