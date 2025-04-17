document.addEventListener('DOMContentLoaded', () => {
    // Load inventory records when the DOM is ready.
    loadInventories();

    // Update inventory list when rows per page is changed.
    const rowsPerPageDropdown = document.getElementById('rowsPerPageInventory');
    rowsPerPageDropdown.addEventListener('change', () => loadInventories());

    // Listen for pagination link clicks.
    document.addEventListener('click', handlePaginationClick);

    // Search functionality for inventory search modal.
    document.getElementById('inventory-table-section').addEventListener('click', function (event) {
        const btn = event.target.closest('.open-edit');
        if (btn) {
            // Read values from data attributes
            const id = btn.dataset.id;
            const name = btn.dataset.name;
            const category = btn.dataset.category;
            const quantity = btn.dataset.quantity;
            const price = btn.dataset.price;
            const img_album = btn.dataset.img_album;
            const img_desc = btn.dataset.img_desc;
            const img_group = btn.dataset.img_group;

            // Call the edit function with these parameters
            openInventoryEditForm(id, name, category, quantity, price, img_album, img_desc, img_group);
        }
    });

    // Search button in the inventory search modal.
    document.addEventListener('click', function (event) {
        if (event.target.closest('#inventorySearchButton')) {
            const keyword = document.getElementById('inventoryKeyword').value;
            const filter = document.getElementById('inventoryFilter').value;
            searchInventory(keyword, filter);
        }
    });

    // Add product button opens the Add Product modal and resets the form.
    document.getElementById('addProductButton').addEventListener('click', () => {
        resetAddProductForm();
        removeBackdrop();
        openModal('addInventoryModal');
    });

    // Ensure the modal is displayed properly after form validation errors
    const modal = document.getElementById('editInventoryModal');
    if (modal && modal.classList.contains('show')) {
        const modalInstance = new bootstrap.Modal(modal);
        modalInstance.show(); // Show the modal again in case it's not correctly shown after a validation error
    }

    // Reopen the modal if validation errors occur
    const modalToOpen = document.body.getAttribute('data-modal');
    if (modalToOpen) {
        const modalElement = document.getElementById(modalToOpen);
        if (modalElement) {
            // Ensure the modal is properly initialized
            const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
            modalInstance.show();

            // Add an event listener to ensure the modal can be closed
            modalElement.addEventListener('hidden.bs.modal', () => {
                document.body.removeAttribute('data-modal'); // Clear the modal state
                removeBackdrop();
            });
        }
    }
});

// Validate image file type
function validateImageFile(input, errorElementId) {
    const allowedExtensions = ['jpg', 'jpeg', 'png'];
    const file = input.files[0];
    const errorElement = document.getElementById(errorElementId);

    if (file) {
        const fileExtension = file.name.split('.').pop().toLowerCase();
        if (!allowedExtensions.includes(fileExtension)) {
            errorElement.classList.remove('d-none');
            input.value = ''; // Clear the invalid file
            disableSubmitButton(true); // Disable the submit button
        } else {
            errorElement.classList.add('d-none');
            disableSubmitButton(false); // Enable the submit button
        }
    } else {
        errorElement.classList.add('d-none');
        disableSubmitButton(false); // Enable the submit button if no file is selected
    }
}

// Disable or enable the submit button
function disableSubmitButton(disable) {
    const submitButtons = document.querySelectorAll('button[type="submit"]');
    submitButtons.forEach(button => {
        button.disabled = disable;
    });
}

// Utility function to close a modal by ID.
function closeModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        const modalInstance = bootstrap.Modal.getInstance(modalElement);
        if (modalInstance) modalInstance.hide();
    }
    removeBackdrop(); // Ensure no leftover backdrops
}

// Utility function to open a modal by ID.
function openModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        new bootstrap.Modal(modalElement).show();
    } else {
        console.error(`${modalId} not found in the DOM.`);
    }
}

// Utility function to remove any leftover modal backdrop.
function removeBackdrop() {
    const backdrops = document.querySelectorAll('.modal-backdrop');
    backdrops.forEach(backdrop => backdrop.parentNode.removeChild(backdrop));
    document.body.classList.remove('modal-open'); // Ensure the body is not in a "modal-open" state
    document.body.style.overflow = ''; // Reset overflow style
    document.body.style.paddingRight = ''; // Reset padding
}

// Load inventory records from the server via AJAX.
function loadInventories(overrideUrl = null) {
    const section = document.getElementById('inventory-table-section');
    const rowsPerPage = document.getElementById('rowsPerPageInventory').value;

    section.innerHTML = loadingSpinner();

    fetch(overrideUrl || `/inventory-management?rowsPerPage=${rowsPerPage}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => {
        if (response.ok) return response.text();
        throw new Error('Failed to load inventory data.');
    })
    .then(html => {
        section.innerHTML = html;
        // removeBackdrop();
    })
    .catch(error => {
        console.error(error);
        section.innerHTML = `<div class="text-danger text-center">Error loading inventory data.</div>`;
        closeModal('editInventoryModal');  // Explicitly close the inventory edit modal
    });
}

// Handle pagination link clicks for the inventory table.
function handlePaginationClick(event) {
    const link = event.target.closest('.pagination a');
    if (link) {
        event.preventDefault();
        loadInventories(link.href);
    }
}

// Open the edit modal for an inventory item and populate it with data.
function openInventoryEditForm(id, name, category, quantity, price, img_album, img_desc, img_group) {
    populateInventoryForm({ id, name, category, quantity, price, img_album, img_desc, img_group });
    // Close any existing search modal and backdrop before opening.
    closeModal('inventorySearchModal');
    removeBackdrop();
    openModal('editInventoryModal');
}

// Fill the edit inventory form with the provided data.
function populateInventoryForm({ id, name, category, quantity, price, img_album, img_desc }) {
    document.getElementById('editInventoryId').value = id;
    document.getElementById('editInventoryName').value = name;
    document.getElementById('editInventoryCategory').value = category;
    document.getElementById('editInventoryQuantity').value = quantity;
    document.getElementById('editInventoryPrice').value = price;

    // File inputs cannot be pre-filled for security reasons, so we leave them empty
    document.getElementById('editInventoryImgAlbum').value = '';
    document.getElementById('editInventoryImgDesc').value = '';
}

// Reset the fields in the "Add Product" modal.
function resetAddProductForm() {
    document.getElementById('addInventoryName').value = '';
    document.getElementById('addInventoryCategory').value = '';
    document.getElementById('addInventoryQuantity').value = '';
    document.getElementById('addInventoryPrice').value = '';
    document.getElementById('addInventoryImgAlbum').value = '';
    document.getElementById('addInventoryImgDesc').value = '';
    // Removed the line resetting 'addInventoryImgGroup' as it does not exist
}

// // Utility function to close a modal by ID.
// function closeModal(modalId) {
//     const modalElement = document.getElementById(modalId);
//     if (modalElement) {
//         const modalInstance = bootstrap.Modal.getInstance(modalElement);
//         if (modalInstance) modalInstance.hide();
//     }
// }

// // Utility function to open a modal by ID.
// function openModal(modalId) {
//     const modalElement = document.getElementById(modalId);
//     if (modalElement) {
//         new bootstrap.Modal(modalElement).show();
//     } else {
//         console.error(`${modalId} not found in the DOM.`);
//     }
// }

// // Utility function to remove any leftover modal backdrop.
// function removeBackdrop() {
//     const backdrops = document.querySelectorAll('.modal-backdrop');
//     backdrops.forEach(backdrop => backdrop.parentNode.removeChild(backdrop));
// }

// Return a loading spinner HTML snippet.
function loadingSpinner() {
    return `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>`;
}

// Search inventory items based on keyword and filter.
function searchInventory(keyword, filter) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`/inventory/search?keyword=${encodeURIComponent(keyword)}&filter=${encodeURIComponent(filter)}`, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(response => response.json())
        .then(data => {
            const resultsDiv = document.getElementById('inventorySearchResults');
            resultsDiv.innerHTML = '';

            if (data.inventories && data.inventories.length > 0) {
                let table = '<table class="table table-bordered"><thead><tr>';
                table += '<th>Name</th><th>Category</th><th>Quantity</th><th>Price</th><th>Actions</th>';
                table += '</tr></thead><tbody>';

                data.inventories.forEach(item => {
                    table += `<tr>
                            <td>${item.name}</td>
                            <td>${item.category}</td>
                            <td>${item.quantity}</td>
                            <td>${item.price}</td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="openInventoryEditForm(
                                    '${item.id}',
                                    '${item.name}',
                                    '${item.category}',
                                    '${item.quantity}',
                                    '${item.price}',
                                    '${item.img_album}',
                                    '${item.img_desc}',
                                    '${item.img_group}'
                                )">Edit</button>
                                <form action="/inventory/${item.id}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this inventory item?');">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                          </tr>`;
                });

                table += '</tbody></table>';
                resultsDiv.innerHTML = table;
            } else {
                resultsDiv.innerHTML = '<p>No inventory items found.</p>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('inventorySearchResults').innerHTML = '<p class="text-danger">Error searching inventory items.</p>';
        });
}