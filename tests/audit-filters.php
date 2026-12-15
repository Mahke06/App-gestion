<?php
// php tests/audit-filters.php — base temporaire uniquement.
$root = dirname(__DIR__);
require_once $root . '/app/repositories/AuditLogRepository.php';
function checkAudit($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
    echo 'OK : ' . $message . PHP_EOL;
}
function auditIds($result) { return array_column($result['activities'], 'id_auditlog'); }
$db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$db->exec('PRAGMA foreign_keys=ON');
$db->exec(file_get_contents($root . '/database/schema.sql'));
$db->exec(file_get_contents($root . '/database/seed.sql'));
$db->exec("INSERT INTO user(id_role,nom_user,email,mdp) VALUES(3,'Admin','admin@example.com','unused'),(2,'Gestionnaire','manager@example.com','unused'),(1,'Ancien compte','old@example.com','unused')");
$insert = $db->prepare('INSERT INTO auditlog(id_user,date_creation,activite,commentaire) VALUES(?,?,?,?)');
foreach ([
    [1,'2026-12-10 20:59:59','A créé le jeu #1','Avant la période'],
    [2,'2026-12-10 21:00:00','A modifié le jeu #1','Début inclus'],
    [3,'2026-12-11 20:59:59','A supprimé la catégorie #2','Fin incluse'],
    [1,'2026-12-11 21:00:00','A créé la plateforme #3','Après la période'],
] as $row) $insert->execute($row);
$db->exec('UPDATE user SET id_statut=2,deleted_at=CURRENT_TIMESTAMP WHERE id_user=3');
$repo = new AuditLogRepository($db);
$day = ['from' => '2026-12-10 21:00:00', 'until' => '2026-12-11 21:00:00'];
checkAudit(auditIds($repo->listing($day, 1)) === [3,2], 'dates locales : début inclus et minuit suivant exclu');
checkAudit(auditIds($repo->listing($day + ['action' => 'modification', 'author' => 2], 1)) === [2], 'filtres date, action et auteur combinés');
checkAudit(auditIds($repo->listing(['action' => 'creation'], 1)) === [4,1], 'filtre création');
checkAudit(auditIds($repo->listing(['action' => 'suppression', 'author' => 3], 1)) === [3], 'actions conservées pour un auteur supprimé');
checkAudit(in_array(3, array_column($repo->authors(), 'id_user'), true), 'auteur supprimé présent dans le filtre');
checkAudit($repo->listing(['author' => 3], 1)['activities'][0]['author_deleted_at'] !== null, 'auteur supprimé signalé dans la liste');
try { $repo->listing(['action' => "' OR 1=1 --"], 1); throw new RuntimeException('Action invalide acceptée'); } catch (DomainException $e) {}
checkAudit(true, 'action inconnue refusée');
for ($i = 0; $i < 61; $i++) $insert->execute([1,'2026-12-12 12:00:00','A créé le jeu #' . $i,'Description complète']);
$ids = [];
for ($page = 1; $page <= 3; $page++) {
    $result = $repo->listing([], $page);
    checkAudit(count($result['activities']) <= 25 && $result['total'] === 65 && $result['pages'] === 3, 'pagination de 25 actions, page ' . $page);
    array_push($ids, ...auditIds($result));
}
checkAudit(count(array_unique($ids)) === 65 && $ids === range(65, 1), 'tri stable sans doublon ni action perdue');
checkAudit($repo->listing([], 999)['page'] === 3, 'page trop élevée ramenée à la dernière');
checkAudit($repo->listing([], -1)['page'] === 1, 'page négative ramenée à la première');
checkAudit($repo->listing(['author' => 999], 1)['total'] === 0, 'liste vide si aucun résultat');
checkAudit((int)$db->query('SELECT COUNT(*) FROM auditlog')->fetchColumn() === 65, 'consultation et filtres sans création de nouvelles actions');
checkAudit(!$db->query('PRAGMA foreign_key_check')->fetch(), 'clés étrangères valides');
