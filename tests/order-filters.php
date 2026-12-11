<?php
// php tests/order-filters.php — aucune modification de la base de travail.
require_once dirname(__DIR__) . '/app/repositories/OrderRepository.php';
function checkFilter($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
    echo 'OK : ' . $message . PHP_EOL;
}
function orderIds($result) { return array_map('intval', array_column($result['orders'], 'id_order')); }
$db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$db->exec('PRAGMA foreign_keys=ON');
$db->exec(file_get_contents(dirname(__DIR__) . '/database/schema.sql'));
$db->exec(file_get_contents(dirname(__DIR__) . '/database/seed.sql'));
$db->exec("INSERT INTO user(id_role,nom_user,email,mdp) VALUES (1,'Client A','a@example.com','unused'), (1,'Client B','b@example.com','unused')");
$db->exec("INSERT INTO customer(id_user,nom_customer) VALUES(1,'Client A'),(2,'Client B')");
$db->exec("INSERT INTO customer(id_user,nom_customer,id_statut,deleted_at) VALUES(1,'Ancien client A',2,CURRENT_TIMESTAMP)");
$insert = $db->prepare('INSERT INTO orders(id_customer,id_statut,created_at) VALUES(?,?,?)');
foreach ([[1,1,'2026-12-10 20:59:59'],[1,1,'2026-12-10 21:00:00'],[2,2,'2026-12-11 20:59:59'],[3,3,'2026-12-11 21:00:00'],[1,1,'2026-12-11 20:59:59']] as $row) $insert->execute($row);
$db->exec('INSERT INTO orderline(id_order,id_product,qte,prix_unitaire) VALUES (1,1,2,1000),(1,2,1,3000),(2,1,1,1500),(3,1,1,2000),(4,1,1,99999),(5,1,1,8000)');
$repo = new OrderRepository($db);
checkFilter($repo->listing(null, 1)['total'] === 5, 'comptage des commandes sans doublon malgré plusieurs articles');
$day = ['from' => '2026-12-10 21:00:00', 'until' => '2026-12-11 21:00:00'];
checkFilter(orderIds($repo->listing(null, 1, $day)) === [5,3,2], 'journée locale avec début inclus et fin au minuit suivant exclue');
checkFilter(orderIds($repo->listing(null, 1, $day + ['status' => 2, 'client' => 2])) === [3], 'date, statut et client combinés');
checkFilter(orderIds($repo->listing(null, 1, ['client' => 3])) === [4], 'anciennes commandes filtrables par client supprimé');
checkFilter(in_array(3, array_column($repo->filterCustomers(), 'id_customer')), 'client supprimé présent dans les choix de l’historique');
checkFilter(count($repo->statuses()) === 3, 'trois statuts disponibles');
checkFilter(orderIds($repo->listing(1, 1, $day + ['client' => 2])) === [5,2], 'un filtre client ne peut pas changer le propriétaire');
checkFilter($repo->listing(1, 1, ['status' => 2])['total'] === 0, 'aucune commande payée d’un autre utilisateur exposée');
checkFilter(orderIds($repo->listing(null, 1, ['sort' => 'date_asc'])) === [1,2,3,5,4], 'tri par date ancienne avec égalités stables');
checkFilter(orderIds($repo->listing(null, 1, ['sort' => 'date_desc'])) === [4,5,3,2,1], 'tri par date récente');
checkFilter(orderIds($repo->listing(null, 1, ['sort' => 'amount_asc'])) === [4,2,3,1,5], 'tri du montant croissant avec total annulé à zéro');
checkFilter(orderIds($repo->listing(null, 1, ['sort' => 'amount_desc'])) === [5,1,3,2,4], 'tri du montant décroissant sur les prix enregistrés');
checkFilter(orderIds($repo->listing(null, 1, ['sort' => 'invalid; DROP TABLE orders'])) === [4,5,3,2,1], 'tri inconnu ignoré sans SQL utilisateur');
for ($i=0; $i<60; $i++) {
    $insert->execute([1,1,'2026-12-11 20:59:59']);
    $line = $db->prepare('INSERT INTO orderline(id_order,id_product,qte,prix_unitaire) VALUES(?,1,1,?)');
    $line->execute([(int)$db->lastInsertId(), 1000+$i]);
}
$ids = [];
for ($page=1; $page<=3; $page++) $ids = array_merge($ids, orderIds($repo->listing(null, $page, ['sort' => 'amount_asc'])));
checkFilter(count($ids) === 65 && count(array_unique($ids)) === 65, 'pagination sans commandes perdues ou répétées');
$last = $repo->listing(null, 999);
checkFilter($last['page'] === 3 && count($last['orders']) === 15, 'page hors limites ramenée à la dernière page');
checkFilter($repo->listing(2, 1, ['client' => 1])['total'] === 1, 'isolation du deuxième utilisateur après pagination');
checkFilter(!$db->query('PRAGMA foreign_key_check')->fetch(), 'clés étrangères valides');
