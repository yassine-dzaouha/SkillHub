<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/validation.php';

$stmt = $pdo->query(" SELECT * FROM categories");
$categorys = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query(" SELECT * FROM formateurs");
$formateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM formations WHERE id = :id');
$stmt->execute(['id' => $id]);
$formation = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- PHP: remplacer le titre ci-dessous par la variable $pageTitle (avec htmlspecialchars) -->
    <title>SkillHub - Modifier la formation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: "#ecfdf5",
                            100: "#d1fae5",
                            500: "#10b981",
                            600: "#059669",
                            700: "#047857",
                            800: "#065f46"
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col">

    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 bg-white text-brand-700 px-3 py-2 rounded">Aller au contenu</a>

    <?php require __DIR__ . "/includes/header.php" ?>

    <main id="main" class="max-w-6xl mx-auto px-4 py-8 w-full flex-1">
        <a href="index.php" class="text-sm text-brand-700 hover:underline">&larr; Retour au catalogue</a>
        <h1 class="mt-4 mb-6 text-2xl font-semibold">Modifier la formation</h1>

        <?php if (isset($_GET['errors'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Erreur ! </strong>
                <span class="block sm:inline"><?php echo htmlspecialchars($_GET['errors']); ?></span>
            </div>
        <?php endif; ?>
        <form method="POST" action="modifier.php" class="bg-white rounded-lg shadow p-6">
            <input type="hidden" name="id" value="<?= htmlspecialchars($formation['id'] ?? '') ?>">
            <div class="grid gap-4 sm:grid-cols-2">

                <div class="sm:col-span-2">
                    <label for="title" class="block text-sm font-medium mb-1">Intitulé</label>
                    <input type="text" id="title" name="title" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500" value="<?= htmlspecialchars($formation['title'] ?? '') ?>">
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium mb-1">Description</label>
                    <textarea id="description" name="description" rows="4" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500"><?= htmlspecialchars($formation['description'] ?? '') ?></textarea>
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium mb-1">Catégorie</label>
                    <select id="category_id" name="category" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="">Choisir...</option>
                        <?php foreach ($categorys as $cat) { ?>
                            <option value="<?= htmlspecialchars($cat["id"]) ?>" <?= ($formation['category_id'] ?? '') == $cat["id"] ? 'selected' : '' ?>><?= htmlspecialchars($cat["name"]) ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label for="formateur_id" class="block text-sm font-medium mb-1">Formateur</label>
                    <select id="formateur_id" name="formateur" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="">Choisir...</option>
                        <?php foreach ($formateurs as $formateur) { ?>
                            <option value="<?= htmlspecialchars($formateur["id"]) ?>" <?= ($formation['formateur_id'] ?? '') == $formateur["id"] ? 'selected' : '' ?>><?= htmlspecialchars($formateur["name"]) ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label for="level" class="block text-sm font-medium mb-1">Niveau</label>
                    <select id="level" name="level" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="Debutant" <?= ($formation['level'] ?? '') == 'Debutant' ? 'selected' : '' ?>>Débutant</option>
                        <option value="Intermediaire" <?= ($formation['level'] ?? '') == 'Intermediaire' ? 'selected' : '' ?>>Intermédiaire</option>
                        <option value="Avance" <?= ($formation['level'] ?? '') == 'Avance' ? 'selected' : '' ?>>Avancé</option>
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium mb-1">Statut</label>
                    <select id="status" name="status" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="Disponible" <?= ($formation['status'] ?? '') == 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                        <option value="Complet" <?= ($formation['status'] ?? '') == 'Complet' ? 'selected' : '' ?>>Complet</option>
                        <option value="Annule" <?= ($formation['status'] ?? '') == 'Annule' ? 'selected' : '' ?>>Annulé</option>
                    </select>
                </div>

                <div>
                    <label for="duration" class="block text-sm font-medium mb-1">Durée (heures)</label>
                    <input type="number" id="duration" name="duration" min="1" step="1" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500" value="<?= htmlspecialchars($formation['duration'] ?? '') ?>">
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium mb-1">Prix (DH)</label>
                    <input type="number" id="price" name="price" min="0" step="0.01" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500" value="<?= htmlspecialchars($formation['price'] ?? '') ?>">
                </div>

                <div>
                    <label for="start_date" class="block text-sm font-medium mb-1">Date de début</label>
                    <input type="date" id="start_date" name="start_date" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500" value="<?= htmlspecialchars($formation['start_date'] ?? '') ?>">
                </div>

                <div>
                    <label for="places" class="block text-sm font-medium mb-1">Nombre de places</label>
                    <input type="number" id="places" name="places" min="1" step="1" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500" value="<?= htmlspecialchars($formation['places'] ?? '') ?>">
                </div>

                <div class="sm:col-span-2">
                    <label for="image_url" class="block text-sm font-medium mb-1">Image (URL)</label>
                    <input type="url" id="image_url" name="image_url" placeholder="https://..." required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500" value="<?= htmlspecialchars($formation['image_url'] ?? '') ?>">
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