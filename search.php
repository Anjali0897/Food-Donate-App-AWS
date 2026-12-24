<?php require_once __DIR__.'/config.php';
$q=db()->prepare('SELECT * FROM donors WHERE area LIKE ? ORDER BY id DESC LIMIT 50');
$q->execute(['%'.mb_substr((string)($_GET['area'] ?? ''),0,60).'%']); $rows=$q->fetchAll(PDO::FETCH_ASSOC);
