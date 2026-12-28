<?php 

require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = $_POST["id"];

$stmt = $pdo->prepare('SELECT id FROM formations WHERE id = :id');
$stmt->execute(['id' => $id]);
if (!$stmt->fetch()) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('DELETE FROM formations WHERE id = :id');
$stmt->execute(["id" => $id]);

header('Location: index.php');
exit;

?>