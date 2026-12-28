<?php
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query(" SELECT categories.id, categories.name, COUNT(formations.category_id) AS formations_nb FROM categories 
                    INNER JOIN formations ON categories.id = formations.category_id GROUP BY formations.category_id");

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- PHP: remplacer le titre ci-dessous par la variable $pageTitle (avec htmlspecialchars) -->
    <title>SkillHub - Catégories</title>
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
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <h1 class="text-2xl font-semibold">Catégories</h1>
            <button type="button" data-add-item="Ajouter une catégorie" class="px-4 py-2 rounded bg-brand-700 text-white font-medium hover:bg-brand-800">+ Ajouter</button>
        </div>

        <!-- PHP: si la liste est vide, afficher un message (Aucun element pour le moment.) -->
        <!-- PHP: si la suppression est refusee (des formations utilisent cet element), utiliser le message flash d'erreur -->
        <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Erreur ! </strong>
                <span class="block sm:inline"><?php echo htmlspecialchars($_GET['error']); ?></span>
            </div>
        <?php endif; ?>
        <?php if(empty($categories)) :?>
            <p class="text-center text-gray-500 py-12">Aucune catégorie trouvée.</p>
        <?php endif; ?>
        
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm text-left">
                <caption class="sr-only">Liste : Catégories</caption>
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th scope="col" class="px-4 py-3">ID</th>
                        <th scope="col" class="px-4 py-3">Nom</th>
                        <th scope="col" class="px-4 py-3">Formations</th>
                        <th scope="col" class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <!-- PHP: boucle sur les lignes ; "Formations" = COUNT via LEFT JOIN + GROUP BY -->
                     <?php foreach($categories as $category): ?>
                    <tr>
                        <td class="px-4 py-3"><?php echo htmlspecialchars($category['id']); ?></td>
                        <td class="px-4 py-3 font-medium"><?php echo htmlspecialchars($category['name']); ?></td>
                        <td class="px-4 py-3"><?php echo htmlspecialchars($category['formations_nb']); ?></td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <button type="button" data-edit-id="<?php echo htmlspecialchars($category['id']); ?>" data-edit-name="<?php echo htmlspecialchars($category['name']); ?>" data-edit-title="Modifier la catégorie" class="px-3 py-1 rounded border border-gray-300 hover:bg-gray-100">Modifier</button>
                            <button type="button" data-delete-id="<?php echo htmlspecialchars($category['id']); ?>" data-delete-name="<?php echo htmlspecialchars($category['name']); ?>" class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700">Supprimer</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <dialog id="itemDialog" aria-labelledby="itemDialogTitle" class="w-full max-w-md rounded-lg p-0 backdrop:bg-black/50 m-auto">
            <form method="POST" action="categories.php" class="p-6">
                <h2 id="itemDialogTitle" class="text-lg font-semibold mb-4">Ajouter une catégorie</h2>
                <!-- PHP: afficher l'erreur de validation ici -->
                <input type="hidden" name="id" value=""> <!-- vide = ajout, rempli = modification -->
                <label for="item_name" class="block text-sm font-medium mb-1">Nom</label>
                <input type="text" id="item_name" name="name" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" data-close-dialog class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-100">Annuler</button>
                    <button type="submit" class="px-4 py-2 rounded bg-brand-700 text-white font-medium hover:bg-brand-800">Enregistrer</button>
                </div>
            </form>
        </dialog>

    <dialog id="deleteDialog" aria-labelledby="deleteTitle" class="w-full max-w-md rounded-lg p-0 backdrop:bg-black/50 m-auto">
        <form method="POST" action="delete-categorie.php" class="p-6">
            <h2 id="deleteTitle" class="text-lg font-semibold">Confirmer la suppression</h2>
            <p class="mt-2 text-sm text-gray-600">
                Voulez-vous vraiment supprimer <strong id="deleteName">cet élément</strong> ? Cette action est définitive.
            </p>
            <input type="hidden" name="id" id="deleteId" value="">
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
