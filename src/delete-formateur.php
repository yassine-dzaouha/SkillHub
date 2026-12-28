<?php 

    require __DIR__ . '/../config/database.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php');
        exit;
    }

    $id = $_POST["id"];

    $stmt = $pdo->prepare('SELECT id FROM formateurs WHERE id = :id');
    $stmt->execute(['id' => $id]);
    if (!$stmt->fetch()) {
        header('Location: formateurs.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM formations WHERE formateur_id = :id');
    $stmt->execute(['id' => $id]);

    if ($stmt->fetchColumn() > 0) {
        $error = 'Impossible de supprimer : ce formateur a encore des formations.';
        header('Location: formateurs.php?error=' . urlencode($error));
        exit;
    }

    $stmt = $pdo->prepare('DELETE FROM formateurs WHERE id = :id');
    $stmt->execute(["id" => $id]);

    header('Location: formateurs.php');
    exit;

?>