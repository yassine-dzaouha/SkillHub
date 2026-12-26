<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- PHP: remplacer le titre ci-dessous par la variable $pageTitle (avec htmlspecialchars) -->
    <title>SkillHub - __TITLE__</title>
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

    <header class="bg-brand-700 text-white">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="index.php" class="text-xl font-bold">SkillHub</a>
            <nav aria-label="Navigation principale">
                <!-- PHP: ajouter aria-current="page" et underline sur la page active -->
                <ul class="flex flex-wrap gap-4 text-sm font-medium">
                    <li><a href="index.php" class="hover:underline">Formations</a></li>
                    <li><a href="formateurs.php" class="hover:underline">Formateurs</a></li>
                    <li><a href="categories.php" class="hover:underline">Catégories</a></li>
                    <li><a href="dashboard.php" class="hover:underline">Tableau de bord</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="main" class="max-w-6xl mx-auto px-4 py-8 w-full flex-1">
