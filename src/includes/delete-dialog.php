    <dialog id="deleteDialog" aria-labelledby="deleteTitle" class="w-full max-w-md rounded-lg p-0 backdrop:bg-black/50 m-auto">
        <form method="POST" action="delete.php" class="p-6">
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
