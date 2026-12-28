<?php 

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/validation.php';

$stmt = $pdo->query(" SELECT * FROM categories");
$categorys = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query(" SELECT * FROM formateurs");
$formateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$error = [];
$oldData = false;
if($_SERVER["REQUEST_METHOD"] === 'POST'){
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

    $oldData = $_POST;
    $errors = validateFormation($_POST);

    if(empty($errors)){
        $stmt = $pdo->prepare("INSERT INTO formations (title, description, category_id, formateur_id, level, duration, price, start_date, places, image_url, status)
                                VALUES (?, ?, ?, ?, ? ,?, ?, ?, ? , ?, ?)");
        $stmt->execute([$title, $desc, $category, $formateur, $level, $duration, $price, $start_date, $places, $image_url, $status]);

        header ("Location: /index.php");
        exit;
    }
};

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- PHP: remplacer le titre ci-dessous par la variable $pageTitle (avec htmlspecialchars) -->
    <title>SkillHub - Ajouter une formation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { brand: {
                50: "#ecfdf5", 100: "#d1fae5", 500: "#10b981",
                600: "#059669", 700: "#047857", 800: "#065f46"
            } } } }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">

    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 bg-white text-brand-700 px-3 py-2 rounded">Aller au contenu</a>

    <?php require __DIR__ . "/includes/header.php" ?>

    <div class="max-w-6xl mx-auto px-4 mt-4 w-full">
        <!-- PHP: message flash de succes (afficher seulement s'il existe) -->
        <div role="status" class="rounded border border-green-200 bg-green-50 text-green-800 p-3 text-sm">
            Message de confirmation (ex: Formation ajoutée avec succès.)
        </div>
        <!-- PHP: message flash d'erreur (afficher seulement s'il existe)
        <div role="alert" class="rounded border border-red-200 bg-red-50 text-red-800 p-3 text-sm">
            Message d'erreur
        </div>
        -->
    </div>

    <main id="main" class="max-w-6xl mx-auto px-4 py-8 w-full flex-1">
        <a href="index.php" class="text-sm text-brand-700 hover:underline">&larr; Retour au catalogue</a>
        <h1 class="mt-4 mb-6 text-2xl font-semibold">Ajouter une formation</h1>

        <?php if (!empty($errors)): ?>
            <div role="alert" class="rounded border border-red-200 bg-red-50 text-red-800 p-3 text-sm mb-5">
                <?= htmlspecialchars($errors[0]) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="create.php" class="bg-white rounded-lg shadow p-6">
            <div class="grid gap-4 sm:grid-cols-2">

                <div class="sm:col-span-2">
                    <label for="title" class="block text-sm font-medium mb-1">Intitulé</label>
                    <!-- PHP: pre-remplir avec l'ancienne valeur (htmlspecialchars) dans l'attribut value -->
                    <input type="text" id="title" name="title" value="<?=htmlspecialchars($oldData['title']?? '') ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium mb-1">Description</label>
                    <textarea id="description" name="description" rows="4" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <?= htmlspecialchars($oldData['description'] ?? '') ?>
                    </textarea>
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium mb-1">Catégorie</label>
                    <select id="category" name="category" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="">Choisir...</option>
                        <?php foreach($categorys as $cat){ ?>
                        <option value="<?= $cat["id"] ?>" <?= isset($oldData['category']) && $oldData['category'] == $cat["id"] ? 'selected' : '' ?>><?= $cat["name"] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label for="formateur" class="block text-sm font-medium mb-1">Formateur</label>
                    <select id="formateur" name="formateur" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="">Choisir...</option>
                        <!-- PHP: boucle sur les formateurs -->
                        <?php foreach($formateurs as $for){ ?>
                            <option value="<?= $for["id"] ?>" <?= isset($oldData['formateur']) && $oldData['formateur'] == $for["id"] ? 'selected' : '' ?>><?= $for["name"] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label for="level" class="block text-sm font-medium mb-1">Niveau</label>
                    <select id="level" name="level" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="Debutant" <?= isset($oldData['level']) && $oldData['level'] == 'Débutant' ? 'selected' : '' ?>>Débutant</option>
                        <option value="Intermediaire" <?= isset($oldData['level']) && $oldData['level'] == 'Intermédiaire' ? 'selected' : '' ?>>Intermédiaire</option>
                        <option value="Avance" <?= isset($oldData['level']) && $oldData['level'] == 'Avancé' ? 'selected' : '' ?>>Avancé</option>
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium mb-1">Statut</label>
                    <select id="status" name="status" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="Disponible" <?= isset($oldData['status']) && $oldData['status'] == 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                        <option value="Complet" <?= isset($oldData['status']) && $oldData['status'] == 'Complet' ? 'selected' : '' ?>>Complet</option>
                        <option value="Annulé" <?= isset($oldData['status']) && $oldData['status'] == 'Annulé' ? 'selected' : '' ?>>Annulé</option>
                    </select>
                </div>

                <div>
                    <label for="duration" class="block text-sm font-medium mb-1">Durée (heures)</label>
                    <input type="number" id="duration" name="duration" min="1" step="1" value="<?= htmlspecialchars($oldData['duration'] ?? '') ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium mb-1">Prix (DH)</label>
                    <input type="number" id="price" name="price" min="0" step="0.01" value="<?= htmlspecialchars($oldData['price'] ?? '') ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>

                <div>
                    <label for="start_date" class="block text-sm font-medium mb-1">Date de début</label>
                    <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($oldData['start_date'] ?? '') ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>

                <div>
                    <label for="places" class="block text-sm font-medium mb-1">Nombre de places</label>
                    <input type="number" id="places" name="places" min="1" step="1" value="<?= htmlspecialchars($oldData['places'] ?? '') ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>

                <div class="sm:col-span-2">
                    <label for="image_url" class="block text-sm font-medium mb-1">Image (URL)</label>
                    <input type="url" id="image_url" name="image_url" value="<?= htmlspecialchars($oldData['image_url'] ?? '') ?>" placeholder="https://..." required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <a href="index.php" class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-100">Annuler</a>
                <button type="submit" class="px-4 py-2 rounded bg-brand-700 text-white font-medium hover:bg-brand-800">Enregistrer</button>
            </div>
        </form>
    </main>

    <footer class="bg-white border-t text-center text-sm text-gray-500 py-4">
        SkillHub &copy; 2026
    </footer>

    <script src="assets/app.js"></script>
</body>
</html>
