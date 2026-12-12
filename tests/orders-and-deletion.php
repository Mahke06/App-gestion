<?php
// php tests/orders-and-deletion.php — utilise uniquement une base temporaire.
$root = dirname(__DIR__);
foreach (['entities/AuditLog', 'repositories/AuditLogRepository', 'repositories/StockRepository', 'repositories/ProductRepository', 'repositories/CustomerRepository', 'repositories/OrderRepository', 'repositories/DashboardRepository', 'repositories/UserRepository'] as $file) {
    require_once $root . '/app/' . $file . '.php';
}
function verify($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
    echo 'OK : ' . $message . PHP_EOL;
}
function refused(callable $action, $message) {
    try { $action(); } catch (DomainException $e) { verify(true, $message); return; }
    throw new RuntimeException($message);
}
$path = tempnam(sys_get_temp_dir(), 'gamestore-orders-');
try {
    $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
    $db = new PDO('sqlite:' . $path, null, null, $options);
    $db->exec('PRAGMA foreign_keys=ON');
    $db->exec(file_get_contents($root . '/database/schema.sql'));
    $db->exec(file_get_contents($root . '/database/seed.sql'));
    $db->exec("INSERT INTO user(id_role,nom_user,email,mdp) VALUES (1,'Client test','buyer@example.com','unused'),(3,'Admin test','admin@example.com','unused')");
    $buyer = ['id_user' => 1, 'nom_user' => 'Client test', 'role' => 'Utilisateur'];
    $accounts = new UserRepository($db);
    $accountId = $accounts->create('Compte temporaire', 'account@example.com', password_hash('Initial123!', PASSWORD_DEFAULT));
    $accounts->updateProfile($accountId, 'Compte modifié', 'account-updated@example.com');
    $accounts->updatePassword($accountId, password_hash('Changed123!', PASSWORD_DEFAULT));
    verify((int)$db->query('SELECT COUNT(*) FROM auditlog')->fetchColumn() === 0, 'inscription et changements de compte personnel absents du journal');
    verify($accounts->findById($accountId)['email'] === 'account-updated@example.com'
        && password_verify('Changed123!', $accounts->findPasswordById($accountId)['mdp']), 'nom, e-mail et mot de passe restent modifiables');
    $products = new ProductRepository($db);
    $customers = new CustomerRepository($db);
    $orders = new OrderRepository($db);
    $category = $products->saveCategory(null, 'Catégorie temporaire', 2);
    $db->exec("INSERT INTO platforme(nom_platforme,img) VALUES('Plateforme temporaire','/images/platformes/test.jpg')");
    $platform = (int)$db->lastInsertId();
    $game = $products->saveProduct(null, 'Jeu temporaire', $category, '/images/cover/test.jpg', 'Description', 100000, $platform, 2, 20);
    $auditBefore = (int)$db->query('SELECT COUNT(*) FROM auditlog')->fetchColumn();
    refused(fn() => $products->deletePlatform($platform, 2), 'plateforme contenant des jeux actifs protégée');
    verify($auditBefore === 2, 'actions de gestion du magasin présentes dans le journal');
    $id = $orders->createFromCart($buyer, [$game => 2])['id'];
    $initialHistory = $orders->historiqueStatuts($id);
    verify(count($initialHistory) === 1
        && $initialHistory[0]['ancien_statut'] === null
        && $initialHistory[0]['nouveau_statut'] === 'En attente'
        && $initialHistory[0]['utilisateur'] === 'Client test',
        'statut initial enregistré avec date et utilisateur');
    verify((int)$db->query('SELECT COUNT(*) FROM auditlog')->fetchColumn() === $auditBefore, 'création de commande absente du journal d’audit');
    // Une autre connexion doit voir la commande avant tout paiement.
    $reader = new PDO('sqlite:' . $path, null, null, $options);
    $saved = $reader->query('SELECT o.created_at,s.libelle FROM orders o JOIN statut_commande s ON s.id_statut=o.id_statut WHERE o.id_order=' . $id)->fetch();
    verify($saved && $saved['libelle'] === 'En attente' && $saved['created_at'], 'commande en attente enregistrée en base avant paiement');
    verify($orders->bibliothequeUtilisateur(1)['total'] === 0, 'aucun jeu accordé avant paiement');
    refused(fn() => $orders->modifier($id, 99, [$game => 3], 'modifier'), 'commande protégée contre un autre utilisateur');
    refused(fn() => $orders->modifier($id, 1, [$game => 0], 'modifier'), 'commande vide refusée');
    $db->exec('UPDATE product SET prix=200000 WHERE id_product=' . $game);
    $changed = $orders->modifier($id, 1, [$game => 3], 'modifier');
    verify((int)$db->query('SELECT COUNT(*) FROM auditlog')->fetchColumn() === $auditBefore, 'modification de commande absente du journal d’audit');
    verify($changed['total'] === 300000.0, 'modification avec le prix unitaire enregistré, pas le nouveau prix');
    $orders->modifier($id, 1, [], 'payer');
    $paidHistory = $orders->historiqueStatuts($id);
    verify(count($paidHistory) === 2
        && $paidHistory[1]['ancien_statut'] === 'En attente'
        && $paidHistory[1]['nouveau_statut'] === 'Payée',
        'passage au statut Payée ajouté à l’historique');
    verify((int)$db->query('SELECT COUNT(*) FROM auditlog')->fetchColumn() === $auditBefore, 'paiement absent du journal d’audit');
    refused(fn() => $orders->modifier($id, 1, [], 'annuler'), 'annulation refusée après paiement');
    refused(fn() => $orders->modifier($id, 1, [$game => 2], 'modifier'), 'modification refusée après paiement');
    $pending = $orders->createFromCart($buyer, [$game => 1, 1 => 1])['id'];
    $beforeCount = $db->query('SELECT COUNT(*) FROM product')->fetchColumn();
    $products->deleteProduct($game, 2, 'Retrait du catalogue');
    $deleted = $db->query('SELECT id_statut,deleted_at,img FROM product WHERE id_product=' . $game)->fetch();
    verify($deleted && $deleted['id_statut'] === 2 && $deleted['deleted_at'] && $deleted['img'] === '/images/cover/test.jpg', 'suppression logique avec date, statut et image conservés');
    verify($db->query('SELECT COUNT(*) FROM product')->fetchColumn() === $beforeCount, 'aucune ligne produit effacée');
    verify(!$products->find($game) && !$products->findMany([$game]), 'jeu supprimé indisponible pour le panier');
    refused(fn() => $orders->createFromCart($buyer, [$game => 1]), 'nouvelle commande refusée pour un jeu supprimé');
    refused(fn() => $orders->modifier($pending, 1, [], 'payer'), 'paiement refusé si un jeu a été retiré');
    $orders->modifier($pending, 1, [$game => 0, 1 => 1], 'modifier');
    $orders->modifier($pending, 1, [], 'payer');
    verify(count($orders->find($pending, 1)['lines']) === 1, 'jeu indisponible retiré avant paiement');
    $platformCount = (int)$db->query('SELECT COUNT(*) FROM platforme')->fetchColumn();
    $products->deletePlatform($platform, 2, 'Plateforme retirée');
    $platformRow = $db->query('SELECT id_statut, deleted_at, img FROM platforme WHERE id_platforme=' . $platform)->fetch();
    verify($platformRow && $platformRow['id_statut'] === 2 && $platformRow['deleted_at']
        && $platformRow['img'] === '/images/platformes/test.jpg'
        && (int)$db->query('SELECT COUNT(*) FROM platforme')->fetchColumn() === $platformCount, 'plateforme et image conservées avec date et statut Supprimé');
    verify(!$products->findPlatform($platform)
        && !in_array($platform, array_column($products->platforms(), 'id_platforme'))
        && !in_array($platform, array_column($products->managementPlatforms(), 'id_platforme')), 'plateforme supprimée masquée dans les listes et choix');
    refused(fn() => $products->deletePlatform($platform, 2), 'deuxième suppression de plateforme refusée');
    $categoryCount = (int)$db->query('SELECT COUNT(*) FROM category')->fetchColumn();
    $products->deleteCategory($category, 2, 'Catégorie retirée');
    $categoryRow = $db->query('SELECT id_statut, deleted_at FROM category WHERE id_category=' . $category)->fetch();
    verify($categoryRow && $categoryRow['id_statut'] === 2 && $categoryRow['deleted_at']
        && (int)$db->query('SELECT COUNT(*) FROM category')->fetchColumn() === $categoryCount, 'catégorie conservée en base avec date et statut Supprimé');
    verify(!$products->findCategory($category), 'catégorie supprimée absente des listes actives');
    $history = $orders->find($id, 1);
    verify(count($history['lines']) === 1 && $history['lines'][0]['prix_unitaire'] === 100000.0, 'ancienne commande et ancien prix conservés après suppression');
    verify((bool)$products->findPurchased($game, 1) && !$products->findPurchased($game, 99), 'jeu acheté encore consultable par son propriétaire');
    verify($orders->bibliothequeUtilisateur(1)['total'] === 2, 'bibliothèque conservée après suppression du jeu');
    $oldCustomer = (int)$db->query('SELECT id_customer FROM orders WHERE id_order=' . $id)->fetchColumn();
    $customerCount = (int)$db->query('SELECT COUNT(*) FROM customer')->fetchColumn();
    $customers->delete($oldCustomer, 2, 'Client archivé');
    $customerRow = $db->query('SELECT id_statut, deleted_at FROM customer WHERE id_customer=' . $oldCustomer)->fetch();
    verify($customerRow && $customerRow['id_statut'] === 2 && $customerRow['deleted_at']
        && (int)$db->query('SELECT COUNT(*) FROM customer')->fetchColumn() === $customerCount, 'client conservé en base avec date et statut Supprimé');
    verify(!$customers->find($oldCustomer) && (bool)$orders->find($id, 1), 'client masqué sans perdre ses commandes');
    $next = $orders->createFromCart($buyer, [1 => 1])['id'];
    verify((int)$db->query('SELECT id_customer FROM orders WHERE id_order=' . $next)->fetchColumn() !== $oldCustomer, 'nouvelle commande reliée à un client actif');
    $auditBeforeCancel = (int)$db->query('SELECT COUNT(*) FROM auditlog')->fetchColumn();
    $orders->modifier($next, 1, [], 'annuler');
    $cancelHistory = $orders->historiqueStatuts($next);
    verify(count($cancelHistory) === 2
        && $cancelHistory[1]['ancien_statut'] === 'En attente'
        && $cancelHistory[1]['nouveau_statut'] === 'Annulée',
        'passage au statut Annulée ajouté à l’historique');
    verify((int)$db->query('SELECT COUNT(*) FROM auditlog')->fetchColumn() === $auditBeforeCancel, 'annulation de commande absente du journal d’audit');
    verify($orders->find($next, 1)['statut'] === 'Annulée', 'commande annulée conservée en base');
    verify($orders->find($next, 1)['total'] === 0.0, 'total de commande annulée à zéro');
    $listed = array_column($orders->listing(1, 1)['orders'], null, 'id_order');
    verify($listed[$next]['total'] == 0, 'total annulé à zéro dans la liste');
    $customerId = (int)$db->query('SELECT id_customer FROM orders WHERE id_order=' . $next)->fetchColumn();
    $customerOrders = array_column($customers->detail($customerId)['orders'], null, 'id_order');
    verify($customerOrders[$next]['total'] == 0, 'total annulé à zéro sur la fiche client');
    $dashboardOrders = array_column((new DashboardRepository($db))->recentOrders('0000', '9999'), null, 'id_order');
    verify($dashboardOrders[$next]['total'] == 0, 'total annulé à zéro sur le tableau de bord');
    verify((float)$db->query('SELECT SUM(qte*prix_unitaire) FROM orderline WHERE id_order=' . $next)->fetchColumn() > 0, 'prix historiques conservés malgré le total annulé à zéro');
    refused(fn() => $orders->modifier($next, 1, [], 'payer'), 'paiement refusé après annulation');
    refused(fn() => $orders->modifier($next, 1, [1 => 2], 'modifier'), 'modification refusée après annulation');
    refused(fn() => $orders->modifier($next, 1, [], 'annuler'), 'deuxième annulation refusée');
    refused(fn() => $products->deleteCategory(1, 2), 'catégorie contenant des jeux actifs protégée');
    $db->exec("CREATE TEMP TRIGGER reject_audit BEFORE INSERT ON auditlog BEGIN SELECT RAISE(ABORT,'journal indisponible'); END");
    try { $products->deleteProduct(2, 2); throw new RuntimeException('Suppression non annulée'); } catch (PDOException $e) {}
    verify((bool)$products->find(2), 'échec du journal : suppression annulée aussi');
    $db->exec('DROP TRIGGER reject_audit');
    try { $db->exec('UPDATE product SET id_statut=2 WHERE id_product=2'); throw new RuntimeException('Statut incohérent accepté'); } catch (PDOException $e) {}
    verify((bool)$products->find(2), 'statut supprimé impossible sans date de suppression');
    foreach (['product', 'category', 'platforme', 'customer'] as $table) {
        $foreignKeys = $db->query('PRAGMA foreign_key_list(' . $table . ')')->fetchAll();
        verify((bool)array_filter($foreignKeys, fn($key) => $key['from'] === 'id_statut' && $key['table'] === 'statut'), 'statut en clé étrangère pour ' . $table);
    }
    verify(!$db->query('PRAGMA foreign_key_check')->fetch(), 'clés étrangères valides');
} finally {
    $reader = null;
    $db = null;
    unlink($path);
}
