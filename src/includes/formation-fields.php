<!-- Champs communs a create.php et edit.php -->
<div class="grid gap-4 sm:grid-cols-2">

    <div class="sm:col-span-2">
        <label for="title" class="block text-sm font-medium mb-1">Intitulé</label>
        <!-- PHP: pre-remplir avec l'ancienne valeur (htmlspecialchars) dans l'attribut value -->
        <input type="text" id="title" name="title" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-sm font-medium mb-1">Description</label>
        <textarea id="description" name="description" rows="4" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500"></textarea>
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium mb-1">Catégorie</label>
        <select id="category_id" name="category_id" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
            <option value="">Choisir...</option>
            <!-- PHP: boucle sur les categories (+ attribut selected en edition) -->
            <option value="1">Développement Web</option>
            <option value="2">Design</option>
            <option value="3">Marketing Digital</option>
        </select>
    </div>

    <div>
        <label for="formateur_id" class="block text-sm font-medium mb-1">Formateur</label>
        <select id="formateur_id" name="formateur_id" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
            <option value="">Choisir...</option>
            <!-- PHP: boucle sur les formateurs -->
            <option value="1">Sara Alaoui</option>
            <option value="2">Youssef Benali</option>
        </select>
    </div>

    <div>
        <label for="level" class="block text-sm font-medium mb-1">Niveau</label>
        <select id="level" name="level" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
            <option value="Débutant">Débutant</option>
            <option value="Intermédiaire">Intermédiaire</option>
            <option value="Avancé">Avancé</option>
        </select>
    </div>

    <div>
        <label for="status" class="block text-sm font-medium mb-1">Statut</label>
        <select id="status" name="status" required class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
            <option value="Disponible">Disponible</option>
            <option value="Complet">Complet</option>
            <option value="Annulé">Annulé</option>
        </select>
    </div>

    <div>
        <label for="duration" class="block text-sm font-medium mb-1">Durée (heures)</label>
        <input type="number" id="duration" name="duration" min="1" step="1" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
    </div>

    <div>
        <label for="price" class="block text-sm font-medium mb-1">Prix (DH)</label>
        <input type="number" id="price" name="price" min="0" step="0.01" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
    </div>

    <div>
        <label for="start_date" class="block text-sm font-medium mb-1">Date de début</label>
        <input type="date" id="start_date" name="start_date" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
    </div>

    <div>
        <label for="places" class="block text-sm font-medium mb-1">Nombre de places</label>
        <input type="number" id="places" name="places" min="1" step="1" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
    </div>

    <div class="sm:col-span-2">
        <label for="image_url" class="block text-sm font-medium mb-1">Image (URL)</label>
        <input type="url" id="image_url" name="image_url" placeholder="https://..." required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500">
    </div>
</div>
