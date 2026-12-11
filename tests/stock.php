<?php
// php tests/stock.php — aucune modification de la base de travail.
$root = dirname(__DIR__);
foreach (['entities/AuditLog', 'repositories/AuditLogRepository', 'repositories/StockRepository', 'repositories/ProductRepository', 'repositories/OrderRepository'] as $file) {
    require_once $root . '/app/' . $file . '.php';
}
function checkStock($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
    echo 'OK : ' . $message . PHP_EOL;
}
function rejectStock(callable $action, $message) {
    try { $action(); } catch (DomainException $e) { checkStock(true, $message); return; }
    throw new RuntimeException($message);
}
$path = tempnam(sys_get_temp_dir(), 'gamestore-stock-');
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_TIMEOUT => 5];
$children = [];
$results = [];
try {
    $db = new PDO('sqlite:' . $path, null, null, $options);
    $db->exec('PRAGMA foreign_keys=ON');
    $db->exec(file_get_contents($root . '/database/schema.sql'));
    $db->exec(file_get_contents($root . '/database/seed.sql'));
    $db->exec("INSERT INTO user(id_role,nom_user,email,mdp) VALUES(1,'Client stock','stock@example.com','unused'),(3,'Admin stock','admin-stock@example.com','unused')");
    $buyer = ['id_user' => 1, 'nom_user' => 'Client stock', 'role' => 'Utilisateur'];
    $products = new ProductRepository($db);
    $orders = new OrderRepository($db);
    checkStock((int)$db->query('SELECT COUNT(*) FROM stock')->fetchColumn() === 115, 'une ligne de stock par jeu dans le seed');
    foreach ([-1, 1.5, '1.5', '1e2', '', null, [], true, '2147483648'] as $invalid) {
        rejectStock(fn() => StockRepository::validerQuantite($invalid), 'stock invalide refusé : ' . json_encode($invalid));
    }
    foreach ([-1, '1.5', null, '2147483648'] as $invalid) {
        try {
            $q = $db->prepare('UPDATE stock SET quantite=? WHERE id_product=1');
            $q->execute([$invalid]);
        } catch (PDOException $e) { continue; }
        throw new RuntimeException('La base a accepté un stock invalide.');
    }
    checkStock(true, 'contraintes de stock appliquées aussi par SQLite');
    $game = $products->saveProduct(null, 'Jeu stock', 1, null, 'Texte', 1000, 1, 2, '4');
    checkStock((int)$products->find($game)['stock'] === 4, 'création du jeu et de son stock');
    $audit = (int)$db->query('SELECT COUNT(*) FROM auditlog')->fetchColumn();
    rejectStock(fn() => $orders->createFromCart($buyer, [$game => 5]), 'commande supérieure au stock refusée');
    checkStock((int)$db->query('SELECT COUNT(*) FROM orders')->fetchColumn() === 0, 'aucune commande créée lors du refus');
    $id = $orders->createFromCart($buyer, [$game => 2])['id'];
    checkStock((int)$products->find($game)['stock'] === 4, 'commande en attente sans réservation de stock');
    rejectStock(fn() => $orders->modifier($id, 1, [$game => 5], 'modifier'), 'modification supérieure au stock refusée');
    $orders->modifier($id, 1, [$game => 3], 'modifier');
    checkStock((int)$products->find($game)['stock'] === 4, 'modification de commande sans retrait');
    $orders->modifier($id, 1, [], 'payer');
    checkStock((int)$products->find($game)['stock'] === 1, 'stock retiré au paiement');
    rejectStock(fn() => $orders->modifier($id, 1, [], 'payer'), 'deuxième paiement refusé');
    checkStock((int)$products->find($game)['stock'] === 1, 'aucun double retrait');
    checkStock((int)$db->query('SELECT COUNT(*) FROM auditlog')->fetchColumn() === $audit, 'commandes et retraits de paiement absents de l’audit');
    rejectStock(fn() => $products->saveProduct($game, 'Jeu stock', 1, null, 'Texte', 1000, 1, 2, -1), 'retrait manuel de stock refusé');
    rejectStock(fn() => $products->saveProduct($game, 'Jeu stock', 1, null, 'Texte', 1000, 1, 2, StockRepository::MAX), 'dépassement du stock maximal refusé');
    checkStock((int)$products->find($game)['stock'] === 1, 'stock inchangé après les ajouts invalides');
    $products->saveProduct($game, 'Jeu stock', 1, null, 'Texte', 1000, 1, 2, 0);
    checkStock((int)$products->find($game)['stock'] === 1, 'modification sans ajout : stock inchangé');
    $products->saveProduct($game, 'Jeu stock', 1, null, 'Texte', 1000, 1, 2, 2);
    checkStock((int)$products->find($game)['stock'] === 3, 'quantité ajoutée au stock restant après achat');
    checkStock(str_contains($db->query('SELECT commentaire FROM auditlog ORDER BY id_auditlog DESC LIMIT 1')->fetchColumn(), 'stock : 1 → 3'), 'changement manuel du stock présent dans l’audit du magasin');
    $cancel = $orders->createFromCart($buyer, [$game => 1])['id'];
    $orders->modifier($cancel, 1, [], 'annuler');
    checkStock((int)$products->find($game)['stock'] === 3, 'annulation sans mouvement de stock');

    // Le premier retrait doit aussi être annulé si le deuxième article manque.
    $multi = $orders->createFromCart($buyer, [1 => 2, $game => 2])['id'];
    $db->exec('UPDATE stock SET quantite=0 WHERE id_product=' . $game);
    rejectStock(fn() => $orders->modifier($multi, 1, [], 'payer'), 'stock devenu insuffisant avant paiement');
    checkStock((int)$products->find(1)['stock'] === 20 && $orders->find($multi, 1)['statut'] === 'En attente', 'échec multi-articles : tous les stocks restaurés et statut inchangé');
    $orders->modifier($multi, 1, [1 => 2, $game => 0], 'modifier');
    $orders->modifier($multi, 1, [], 'payer');
    checkStock((int)$products->find(1)['stock'] === 18, 'paiement possible après retrait du jeu en rupture');

    $db->exec('UPDATE stock SET quantite=1 WHERE id_product=' . $game);
    $race = [$orders->createFromCart($buyer, [$game => 1])['id'], $orders->createFromCart($buyer, [$game => 1])['id']];
    if (function_exists('pcntl_fork')) {
        foreach ($race as $index => $orderId) {
            $sockets = stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, STREAM_IPPROTO_IP);
            $resultFile = $path . '-result-' . $index;
            $results[] = $resultFile;
            $pid = pcntl_fork();
            if ($pid === -1) throw new RuntimeException('Impossible de lancer le test simultané.');
            if ($pid === 0) {
                fclose($sockets[0]);
                fread($sockets[1], 1);
                try {
                    $connection = new PDO('sqlite:' . $path, null, null, $options);
                    $connection->exec('PRAGMA foreign_keys=ON');
                    (new OrderRepository($connection))->modifier($orderId, 1, [], 'payer');
                    $outcome = 'paid';
                } catch (DomainException $e) { $outcome = 'refused';
                } catch (Throwable $e) { $outcome = 'error: ' . $e->getMessage(); }
                file_put_contents($resultFile, $outcome);
                exit(0);
            }
            fclose($sockets[1]);
            $children[] = ['pid' => $pid, 'socket' => $sockets[0]];
        }
        foreach ($children as $child) { fwrite($child['socket'], '1'); fclose($child['socket']); }
        foreach ($children as $child) pcntl_waitpid($child['pid'], $status);
        $outcomes = array_map('file_get_contents', $results);
        sort($outcomes);
        checkStock($outcomes === ['paid', 'refused'], 'deux paiements simultanés : un seul obtient la dernière unité');
    } else {
        $orders->modifier($race[0], 1, [], 'payer');
        rejectStock(fn() => $orders->modifier($race[1], 1, [], 'payer'), 'dernière unité déjà vendue refusée');
        echo 'INFO : test simultané ignoré, extension pcntl absente.' . PHP_EOL;
    }
    checkStock((int)$products->find($game)['stock'] === 0, 'stock final à zéro, jamais négatif');
    $products->deleteProduct($game, 2);
    checkStock((int)$db->query('SELECT COUNT(*) FROM stock WHERE id_product=' . $game)->fetchColumn() === 1, 'suppression logique : ligne de stock conservée');
    checkStock(!$db->query('PRAGMA foreign_key_check')->fetch(), 'clés étrangères valides');
} finally {
    foreach ($results as $file) if (file_exists($file)) unlink($file);
    $orders = $products = $db = null;
    if (file_exists($path)) unlink($path);
}
