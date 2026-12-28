<?php 
require __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM formation WHERE id = ?");
$stmt->execute([$id]);
$formation = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- PHP: remplacer le titre ci-dessous par la variable $pageTitle (avec htmlspecialchars) -->
    <title>SkillHub - Détails</title>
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

    <main id="main" class="max-w-6xl mx-auto px-4 py-8 w-full flex-1">
        <!-- PHP: si la formation n'existe pas (id invalide ou introuvable), afficher ce bloc a la place de tout le reste
        <div class="text-center py-12">
            <p class="text-lg text-gray-600">Cette formation n'existe pas.</p>
            <a href="index.php" class="inline-block mt-4 text-brand-700 hover:underline">Retour au catalogue</a>
        </div>
        -->

        <a href="index.php" class="text-sm text-brand-700 hover:underline">&larr; Retour au catalogue</a>

        <article class="mt-4 bg-white rounded-lg shadow overflow-hidden md:flex">
            <img src="<?= htmlspecialchars($formation['image_url']) ?>" alt="PHP et MySQL" class="w-full md:w-2/5 h-64 md:h-auto object-cover">
            <div class="p-6 flex-1">
                <div class="flex flex-wrap items-center gap-3 mb-2">
                    <span class="text-sm text-brand-700"><?= htmlspecialchars($formation['category']) ?></span>
                    <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">Disponible</span>
                </div>
                <h1 class="text-2xl font-semibold"><?= htmlspecialchars($formation['title']) ?></h1>
                <p class="mt-4 text-gray-700"><?= htmlspecialchars($formation['description']) ?></p>

                <dl class="mt-6 grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-gray-500">Formateur</dt><dd class="font-medium"><?= htmlspecialchars($formation['instructor']) ?></dd></div>
                    <div><dt class="text-gray-500">Niveau</dt><dd class="font-medium"><?= htmlspecialchars($formation['level']) ?></dd></div>
                    <div><dt class="text-gray-500">Durée</dt><dd class="font-medium"><?= htmlspecialchars($formation['duration']) ?></dd></div>
                    <div><dt class="text-gray-500">Prix</dt><dd class="font-medium"><?= htmlspecialchars($formation['price']) ?></dd></div>
                    <div><dt class="text-gray-500">Date de début</dt><dd class="font-medium"><?= htmlspecialchars($formation['start_date']) ?></dd></div>
                    <div><dt class="text-gray-500">Places</dt><dd class="font-medium"><?= htmlspecialchars($formation['seats']) ?></dd></div>
                    <div><dt class="text-gray-500">Créée le</dt><dd class="font-medium"><?= htmlspecialchars($formation['created_at']) ?></dd></div>
                </dl>

                <div class="mt-8 flex gap-3">
                    <a href="edit.php?id=1" class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-100">Modifier</a>
                    <button type="button" data-delete-id="1" data-delete-name="PHP et MySQL" class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700">Supprimer</button>
                </div>
            </div>
        </article>

    <dialog id="deleteDialog" aria-labelledby="deleteTitle" class="w-full max-w-md rounded-lg p-0 backdrop:bg-black/50 m-auto">
        <form method="POST" action="delete.php" class="p-6">
            <h2 id="deleteTitle" class="text-lg font-semibold">Confirmer la suppression</h2>
            <p class="mt-2 text-sm text-gray-600">
                Voulez-vous vraiment supprimer <strong id="deleteName">cet élément</strong> ? Cette action est définitive.
            </p>
            <input type="hidden" name="id" id="deleteId" value="<?= htmlspecialchars($formation['id']) ?>">
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" data-close-dialog class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-100">Annuler</button>
                <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white font-medium hover:bg-red-700">Supprimer</button>
            </div>
        </form>
    </dialog>
    </main>

    <footer class="bg-white border-t text-center text-sm text-gray-500 py-4">
        SkillHub &copy; 2026
    </footer>

    <script src="assets/app.js"></script>
</body>
</html>
