<?php
require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->query(" SELECT formations.*, categories.name AS category_name, formateurs.name AS formateur_name
            FROM formations
            INNER JOIN categories ON formations.category_id = categories.id
            INNER JOIN formateurs ON formations.formateur_id = formateurs.id
        ");

$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$statusColors = [
    'Disponible' => 'bg-green-100 text-green-800',
    'Complet'    => 'bg-yellow-100 text-yellow-800',
    'Annule'     => 'bg-red-100 text-red-800',
];

$stmt = $pdo->query(" SELECT * FROM categories");
$categorys = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- PHP: remplacer le titre ci-dessous par la variable $pageTitle (avec htmlspecialchars) -->
    <title>SkillHub - Catalogue</title>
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
        
        <!-- PHP: message flash d'erreur (afficher seulement s'il existe)
        <div role="alert" class="rounded border border-red-200 bg-red-50 text-red-800 p-3 text-sm">
            Message d'erreur
        </div>
        -->
    </div>

    <main id="main" class="max-w-6xl mx-auto px-4 py-8 w-full flex-1">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <h1 class="text-2xl font-semibold">Catalogue des formations</h1>
            <a href="create.php" class="px-4 py-2 rounded bg-brand-700 text-white font-medium hover:bg-brand-800">+ Ajouter une formation</a>
        </div>

        <!-- Recherche / filtres / tri (methode GET) -->
        <form method="GET" action="index.php" class="bg-white rounded-lg shadow p-4 mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <label for="q" class="block text-sm font-medium mb-1">Recherche</label>
                <input type="search" id="q" name="q" placeholder="Intitulé..." class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label for="f_category" class="block text-sm font-medium mb-1">Catégorie</label>
                <select id="f_category" name="category" class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                    <option value="">Toutes</option>
                    <?php foreach($categorys as $cat){?>
                        <option value=<?= $cat["name"] ?>><?= $cat["name"] ?></option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label for="f_level" class="block text-sm font-medium mb-1">Niveau</label>
                <select id="f_level" name="level" class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                    <option value="">Tous</option>
                    <option>Débutant</option><option>Intermédiaire</option><option>Avancé</option>
                </select>
            </div>
            <div>
                <label for="f_status" class="block text-sm font-medium mb-1">Statut</label>
                <select id="f_status" name="status" class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                    <option value="">Tous</option>
                    <option>Disponible</option><option>Complet</option><option>Annulé</option>
                </select>
            </div>
            <div>
                <label for="sort" class="block text-sm font-medium mb-1">Trier par</label>
                <select id="sort" name="sort" class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                    <option value="created_desc">Plus récentes</option>
                    <option value="price_asc">Prix croissant</option>
                    <option value="price_desc">Prix décroissant</option>
                    <option value="duration_asc">Durée croissante</option>
                    <option value="duration_desc">Durée décroissante</option>
                    <option value="date_asc">Date de début</option>
                </select>
            </div>
            <div class="sm:col-span-2 lg:col-span-6 flex gap-3">
                <button type="submit" class="px-4 py-2 rounded bg-brand-700 text-white font-medium hover:bg-brand-800">Appliquer</button>
                <a href="index.php" class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-100">Réinitialiser</a>
            </div>
        </form>
        
        <?php if(empty($formations)) :?>
            <p class="text-center text-gray-500 py-12">Aucune formation trouvée.</p>
        <?php endif; ?>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach($formations as $f) { ?>
                <article class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
                    <img src=<?= $f["image_url"] ?> alt="Gestion Agile" class="h-40 w-full object-cover">
                    <div class="p-4 flex flex-col flex-1">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-brand-700"><?= $f["category_name"] ?></span>

                            <span class="text-xs px-2 py-1 rounded-full <?= $statusColors[$f["status"]]?>"><?= $f["status"] ?></span>
                        </div>
                        <h3 class="text-lg font-semibold"><?= $f["title"] ?></h3>
                        <p class="text-sm text-gray-600 mt-1"><?= $f["formateur_name"] . " . " . $f["level"] ?></p>
                        <p class="text-sm text-gray-600"><?= $f["duration"] ?> · <?= $f["start_date"] ?></p>
                        <p class="font-bold mt-3"><?= $f["price"] ?> DH</p>
                        <div class="mt-auto pt-4 flex flex-wrap items-center gap-2">
                            <a href="details.php?id=<?= htmlspecialchars($f["id"]) ?>" class="text-brand-700 font-medium hover:underline mr-auto">Détails</a>
                            <a href="edit.php?id=<?= htmlspecialchars($f["id"]) ?>" class="px-3 py-1 text-sm rounded border border-gray-300 hover:bg-gray-100">Modifier</a>
                            <button type="button" data-delete-id=<?= $f["id"] ?> data-delete-name=<?= $f["title"] ?> class="px-3 py-1 text-sm rounded bg-red-600 text-white hover:bg-red-700">Supprimer</button>
                        </div>
                    </div>
                </article>
            <?php };?>
        </div>

    </main>
    
    <?php require __DIR__ . "/includes/delete-dialog.php" ?>
    <footer class="bg-white border-t text-center text-sm text-gray-500 py-4">
        SkillHub &copy; 2026
    </footer>
    
    <script src="assets/app.js"></script>
</body>
</html>
