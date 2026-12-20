const API_URL = 'http://127.0.0.1:8000/api/livres';

const booksTableBody = document.getElementById('booksTableBody');
const totalBooks = document.getElementById('totalBooks');
const totalQuantity = document.getElementById('totalQuantity');
const booksCount = document.getElementById('booksCount');
const searchInput = document.getElementById('searchInput');
const bookForm = document.getElementById('bookForm');
const bookModal = document.getElementById('bookModal');
const bookModalTitle = document.getElementById('bookModalTitle');
const saveBookButton = document.getElementById('saveBookButton');

const deleteModal = document.getElementById('deleteModal');
const deleteBookTitle = document.getElementById('deleteBookTitle');
const confirmDeleteButton = document.getElementById('confirmDeleteButton');

let books = [];
let editingBookId = null;
let deletingBookId = null;

async function loadBooks() {
    try {
        const response = await fetch(API_URL, {
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Erreur lors du chargement des livres.');
        }

        const result = await response.json();
        books = result.data;

        displayBooks(books);
        updateStatistics();

    } catch (error) {
        booksTableBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-danger py-5">
                    Impossible de charger les livres.
                </td>
            </tr>
        `;

        console.error(error);
    }
}

function displayBooks(data) {
    if (data.length === 0) {
        booksTableBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                    Aucun livre trouvé.
                </td>
            </tr>
        `;

        booksCount.textContent = '0 livre trouvé';
        return;
    }

    booksTableBody.innerHTML = data.map(book => `
        <tr>
            <td><strong>#${book.id}</strong></td>
            <td><strong>${escapeHTML(book.titre)}</strong></td>
            <td>${escapeHTML(book.auteur)}</td>
            <td><strong>${Number(book.prix).toFixed(2)} DH</strong></td>
            <td>${book.quantite}</td>
            <td>
                <span class="book-status ${Number(book.quantite) > 0 ? 'available' : 'unavailable'}">
                    ${Number(book.quantite) > 0 ? 'Disponible' : 'Épuisé'}
                </span>
            </td>
            <td>
                <button class="action-btn edit-btn" data-action="edit" data-id="${book.id}" title="Modifier">
                    <i class="bi bi-pencil-square"></i>
                </button>
                <button class="action-btn delete-btn" data-action="delete" data-id="${book.id}" title="Supprimer">
                    <i class="bi bi-trash3"></i>
                </button>
            </td>
        </tr>
    `).join('');

    booksCount.textContent = `${data.length} livre(s) affiché(s)`;
}

function updateStatistics() {
    totalBooks.textContent = books.length;

    totalQuantity.textContent = books.reduce(
        (sum, book) => sum + Number(book.quantite),
        0
    );
}

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[character]);
}

function showMessage(message, type = 'success') {
    const toastElement = document.getElementById('appToast');
    const toastMessage = document.getElementById('toastMessage');

    toastMessage.textContent = message;
    toastElement.className = `toast text-bg-${type} border-0`;

    bootstrap.Toast.getOrCreateInstance(toastElement).show();
}

function resetBookForm() {
    bookForm.reset();
    editingBookId = null;
    bookModalTitle.textContent = 'Ajouter un livre';
    saveBookButton.innerHTML = '<i class="bi bi-check2"></i> Enregistrer';
}

function openEditModal(bookId) {
    const book = books.find(item => Number(item.id) === Number(bookId));

    if (!book) {
        showMessage('Livre introuvable.', 'danger');
        return;
    }

    editingBookId = book.id;

    document.getElementById('titre').value = book.titre;
    document.getElementById('auteur').value = book.auteur;
    document.getElementById('prix').value = book.prix;
    document.getElementById('quantite').value = book.quantite;

    bookModalTitle.textContent = 'Modifier un livre';
    saveBookButton.innerHTML = '<i class="bi bi-check2"></i> Enregistrer les modifications';

    bootstrap.Modal.getOrCreateInstance(bookModal).show();
}

function openDeleteModal(bookId) {
    const book = books.find(item => Number(item.id) === Number(bookId));

    if (!book) {
        showMessage('Livre introuvable.', 'danger');
        return;
    }

    deletingBookId = book.id;
    deleteBookTitle.textContent = book.titre;

    bootstrap.Modal.getOrCreateInstance(deleteModal).show();
}

booksTableBody.addEventListener('click', function (event) {
    const editButton = event.target.closest('[data-action="edit"]');
    const deleteButton = event.target.closest('[data-action="delete"]');

    if (editButton) {
        openEditModal(editButton.dataset.id);
    }

    if (deleteButton) {
        openDeleteModal(deleteButton.dataset.id);
    }
});

document.getElementById('addBookButton').addEventListener('click', function () {
    resetBookForm();
});

bookModal.addEventListener('hidden.bs.modal', function () {
    resetBookForm();
});

searchInput.addEventListener('input', function () {
    const searchValue = this.value.toLowerCase().trim();

    const filteredBooks = books.filter(book =>
        String(book.titre).toLowerCase().includes(searchValue) ||
        String(book.auteur).toLowerCase().includes(searchValue)
    );

    displayBooks(filteredBooks);
});

bookForm.addEventListener('submit', async function (event) {
    event.preventDefault();

    const book = {
        titre: document.getElementById('titre').value.trim(),
        auteur: document.getElementById('auteur').value.trim(),
        prix: Number(document.getElementById('prix').value),
        quantite: Number(document.getElementById('quantite').value)
    };

    if (
        !book.titre ||
        !book.auteur ||
        !Number.isFinite(book.prix) ||
        book.prix < 0 ||
        !Number.isInteger(book.quantite) ||
        book.quantite < 0
    ) {
        showMessage('Veuillez vérifier les informations saisies.', 'danger');
        return;
    }

    const isEditing = editingBookId !== null;
    const requestUrl = isEditing
        ? `${API_URL}/${editingBookId}`
        : API_URL;

    try {
        const response = await fetch(requestUrl, {
            method: isEditing ? 'PUT' : 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(book)
        });

        const result = await response.json();

        if (!response.ok) {
            const errors = result.errors
                ? Object.values(result.errors).flat().join(' ')
                : result.message || 'Une erreur est survenue.';

            showMessage(errors, 'danger');
            return;
        }

        bootstrap.Modal.getOrCreateInstance(bookModal).hide();

        await loadBooks();

        showMessage(
            isEditing
                ? 'Livre modifié avec succès !'
                : 'Livre ajouté avec succès !'
        );

        resetBookForm();

    } catch (error) {
        showMessage('Impossible de contacter le serveur.', 'danger');
        console.error(error);
    }
});

confirmDeleteButton.addEventListener('click', async function () {
    if (deletingBookId === null) {
        return;
    }

    confirmDeleteButton.disabled = true;

    try {
        const response = await fetch(`${API_URL}/${deletingBookId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            const result = await response.json();
            throw new Error(result.message || 'Erreur lors de la suppression.');
        }

        bootstrap.Modal.getOrCreateInstance(deleteModal).hide();

        await loadBooks();

        showMessage('Livre supprimé avec succès !');

        deletingBookId = null;

    } catch (error) {
        showMessage(error.message || 'Impossible de supprimer le livre.', 'danger');
        console.error(error);

    } finally {
        confirmDeleteButton.disabled = false;
    }
});

deleteModal.addEventListener('hidden.bs.modal', function () {
    deletingBookId = null;
});

loadBooks();
