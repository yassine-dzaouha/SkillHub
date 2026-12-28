<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- PHP: remplacer le titre ci-dessous par la variable $pageTitle (avec htmlspecialchars) -->
    <title>SkillHub - Tableau de bord</title>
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
        <h1 class="text-2xl font-semibold mb-6">Tableau de bord</h1>

        <!-- PHP: COUNT(*), COUNT avec status Disponible, AVG(price), SUM(places) -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white rounded-lg shadow p-5"><p class="text-sm text-gray-500">Total des formations</p><p class="mt-1 text-3xl font-bold text-brand-700">5</p></div>
            <div class="bg-white rounded-lg shadow p-5"><p class="text-sm text-gray-500">Formations disponibles</p><p class="mt-1 text-3xl font-bold text-brand-700">3</p></div>
            <div class="bg-white rounded-lg shadow p-5"><p class="text-sm text-gray-500">Prix moyen</p><p class="mt-1 text-3xl font-bold text-brand-700">2 240 DH</p></div>
            <div class="bg-white rounded-lg shadow p-5"><p class="text-sm text-gray-500">Total des places</p><p class="mt-1 text-3xl font-bold text-brand-700">95</p></div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <section class="bg-white rounded-lg shadow p-5" aria-labelledby="by-status">
                <h2 id="by-status" class="font-semibold mb-4">Formations par statut</h2>
                <ul class="space-y-3">
                    <li><div class="flex justify-between text-sm mb-1"><span>Disponible</span><span>3</span></div><div class="h-2 bg-gray-200 rounded"><div class="h-2 rounded bg-green-500" style="width: 60%"></div></div></li>
                    <li><div class="flex justify-between text-sm mb-1"><span>Complet</span><span>1</span></div><div class="h-2 bg-gray-200 rounded"><div class="h-2 rounded bg-yellow-500" style="width: 20%"></div></div></li>
                    <li><div class="flex justify-between text-sm mb-1"><span>Annulé</span><span>1</span></div><div class="h-2 bg-gray-200 rounded"><div class="h-2 rounded bg-red-500" style="width: 20%"></div></div></li>
                </ul>
            </section>
            <section class="bg-white rounded-lg shadow p-5" aria-labelledby="by-cat">
                <h2 id="by-cat" class="font-semibold mb-4">Formations par catégorie</h2>
                <!-- PHP: GROUP BY category ; largeur = nombre / total * 100 -->
                <ul class="space-y-3">
                    <li><div class="flex justify-between text-sm mb-1"><span>Développement Web</span><span>1</span></div><div class="h-2 bg-gray-200 rounded"><div class="h-2 rounded bg-brand-600" style="width: 20%"></div></div></li>
                    <li><div class="flex justify-between text-sm mb-1"><span>Design</span><span>1</span></div><div class="h-2 bg-gray-200 rounded"><div class="h-2 rounded bg-brand-600" style="width: 20%"></div></div></li>
                    <li><div class="flex justify-between text-sm mb-1"><span>Marketing Digital</span><span>1</span></div><div class="h-2 bg-gray-200 rounded"><div class="h-2 rounded bg-brand-600" style="width: 20%"></div></div></li>
                    <li><div class="flex justify-between text-sm mb-1"><span>Data</span><span>1</span></div><div class="h-2 bg-gray-200 rounded"><div class="h-2 rounded bg-brand-600" style="width: 20%"></div></div></li>
                    <li><div class="flex justify-between text-sm mb-1"><span>Management</span><span>1</span></div><div class="h-2 bg-gray-200 rounded"><div class="h-2 rounded bg-brand-600" style="width: 20%"></div></div></li>
                </ul>
            </section>
        </div>
    </main>

    <footer class="bg-white border-t text-center text-sm text-gray-500 py-4">
        SkillHub &copy; 2026
    </footer>

    <script src="assets/app.js"></script>
</body>
</html>
