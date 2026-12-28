<?php
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query(" SELECT formateurs.id, formateurs.name, COUNT(formations.formateur_id) AS formations_nb FROM formateurs 
                    INNER JOIN formations ON formateurs.id = formations.formateur_id GROUP BY formations.formateur_id");

$formateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = trim($_POST["name"]);
    if($name == ""){
        $error = "le nom est obligatoire";
    }
    $stmt = $pdo->prepare("INSERT INTO formateurs (name) values (?)");
    $stmt->execute([$name]);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- PHP: remplacer le titre ci-dessous par la variable $pageTitle (avec htmlspecialchars) -->
    <title>SkillHub - Formateurs</title>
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
            <h1 class="text-2xl font-semibold">Formateurs</h1>
            <button type="button" data-add-item="Ajouter un formateur" class="px-4 py-2 rounded bg-brand-700 text-white font-medium hover:bg-brand-800">+ Ajouter</button>
        </div>

        <!-- PHP: si la liste est vide, afficher un message (Aucun element pour le moment.) -->
        <?php if(empty($formateurs)) :?>
            <p class="text-center text-gray-500 py-12">Aucun formateur trouvé.</p>
        <?php endif; ?>
        <!-- PHP: si la suppression est refusee (des formations utilisent cet element), utiliser le message flash d'erreur -->
         <?php if (isset($_GET['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Erreur ! </strong>
                <span class="block sm:inline"><?php echo htmlspecialchars($_GET['error']); ?></span>
            </div>
        <?php endif; ?>
        
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm text-left">
                <caption class="sr-only">Liste : Formateurs</caption>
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
                     <?php foreach($formateurs as $formateur): ?>
                    <tr>
                        <td class="px-4 py-3"><?= htmlspecialchars($formateur['id'] ?? '') ?></td>
                        <td class="px-4 py-3 font-medium"><?= htmlspecialchars($formateur['name'] ?? '') ?></td>
                        <td class="px-4 py-3"><?= htmlspecialchars($formateur['formation_count'] ?? '') ?></td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <button type="button" data-edit-id="<?= htmlspecialchars($formateur['id'] ?? '') ?>" data-edit-name="<?= htmlspecialchars($formateur['name'] ?? '') ?>" data-edit-title="Modifier le formateur" class="px-3 py-1 rounded border border-gray-300 hover:bg-gray-100">Modifier</button>
                            <button type="button" data-delete-id="<?= htmlspecialchars($formateur['id'] ?? '') ?>" data-delete-name="<?= htmlspecialchars($formateur['name'] ?? '') ?>" class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700">Supprimer</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <dialog id="itemDialog" aria-labelledby="itemDialogTitle" class="w-full max-w-md rounded-lg p-0 backdrop:bg-black/50 m-auto">
            <form method="POST" action="formateurs.php" class="p-6">
                <h2 id="itemDialogTitle" class="text-lg font-semibold mb-4">Ajouter un formateur</h2>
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
            <form method="POST" action="delete-formateur.php" class="p-6">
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
