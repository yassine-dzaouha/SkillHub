<?php 

require __DIR__ . '/../config/database.php';
require __DIR__ . '/includes/validation.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // header('Location: index.php');
    exit("Invalid request method.");
}

$id = $_POST["id"];

$stmt = $pdo->prepare('SELECT id FROM formations WHERE id = :id');
$stmt->execute(['id' => $id]);

if (!$stmt->fetch()) {
    // header('Location: index.php');
    exit("Formation not found.");
}

$title = trim($_POST["title"]);
$desc = trim($_POST["description"]);
$category = trim($_POST["category"]);
$formateur = trim($_POST["formateur"]);
$level = trim($_POST["level"]);
$status = trim($_POST["status"]);
$duration = trim($_POST["duration"]);
$price = trim($_POST["price"]);
$start_date = trim($_POST["start_date"]);
$places = trim($_POST["places"]);
$image_url = trim($_POST["image_url"]);

$errors = validateFormation($_POST);

if(empty($errors)){
    $stmt = $pdo->prepare("UPDATE formations SET title = ?, description = ?, category_id = ?, formateur_id = ?, level = ?, duration = ?, price = ?, start_date = ?, places = ?, image_url = ?, status = ?
                            WHERE id = ?");
    $stmt->execute([$title, $desc, (int)$category, (int)$formateur, $level, (int)$duration, (float)$price, $start_date, (int)$places, $image_url, $status, (int)$id]);

    header ("Location: /index.php");
    exit;
}

header("Location: /edit.php?id=$id&errors=" . urlencode($errors[0]));

?>