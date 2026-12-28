<?php 

    require __DIR__ . '/../config/database.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: categories.php');
        exit;
    }

    $id = $_POST["id"];

    $stmt = $pdo->prepare('SELECT id FROM categories WHERE id = :id');
    $stmt->execute(['id' => $id]);
    if (!$stmt->fetch()) {
        header('Location: categories.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM formations WHERE category_id = :id');
    $stmt->execute(['id' => $id]);

    if ($stmt->fetchColumn() > 0) {
        $error = 'Impossible de supprimer : cette catégorie a encore des formations.';
        header('Location: categories.php?error=' . urlencode($error));
        exit;
    }

    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = :id');
    $stmt->execute(["id" => $id]);

    header('Location: categories.php');
    exit;

?>