// Ouvrir un dialog : <button data-open-dialog="idDuDialog">
document.querySelectorAll('[data-open-dialog]').forEach(btn =>
    btn.addEventListener('click', () => document.getElementById(btn.dataset.openDialog).showModal()));

// Fermer : <button data-close-dialog>
document.querySelectorAll('[data-close-dialog]').forEach(btn =>
    btn.addEventListener('click', () => btn.closest('dialog').close()));

// Fermer en cliquant en dehors du dialog
document.querySelectorAll('dialog').forEach(d =>
    d.addEventListener('click', e => { if (e.target === d) d.close(); }));

// Suppression : <button data-delete-id="3" data-delete-name="PHP et MySQL">
const deleteDialog = document.getElementById('deleteDialog');
document.querySelectorAll('[data-delete-id]').forEach(btn =>
    btn.addEventListener('click', () => {
        document.getElementById('deleteId').value = btn.dataset.deleteId;
        document.getElementById('deleteName').textContent = btn.dataset.deleteName;
        deleteDialog.showModal();
    }));

// Ajout / modification (formateurs, categories)
const itemDialog = document.getElementById('itemDialog');
if (itemDialog) {
    const setItem = (title, id, name) => {
        document.getElementById('itemDialogTitle').textContent = title;
        itemDialog.querySelector('[name=id]').value = id;
        itemDialog.querySelector('[name=name]').value = name;
        itemDialog.showModal();
    };
    document.querySelectorAll('[data-add-item]').forEach(btn =>
        btn.addEventListener('click', () => setItem(btn.dataset.addItem, '', '')));
    document.querySelectorAll('[data-edit-id]').forEach(btn =>
        btn.addEventListener('click', () => setItem(btn.dataset.editTitle, btn.dataset.editId, btn.dataset.editName)));
}
