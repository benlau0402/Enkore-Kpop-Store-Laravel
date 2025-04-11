// Wait for the DOM to fully load before running the script
document.addEventListener('DOMContentLoaded', () => {
    // If there's a modal already open, show it
    const modal = document.querySelector('.modal.show');
    if (modal) {
        const editModal = document.getElementById('editUserModal');
        new bootstrap.Modal(editModal).show();
    }

    // Handle loading users for both "customer" and "admin" types
    const userTypes = ['customer', 'admin'];
    userTypes.forEach(type => {
        loadUsers(type); // Load users for the type
        const rowsPerPageDropdown = document.getElementById(`rowsPerPage${capitalize(type)}`);
        rowsPerPageDropdown.addEventListener('change', () => loadUsers(type)); // Reload users when rows per page changes
    });

    // Handle pagination clicks
    document.addEventListener('click', handlePaginationClick);
});

// Function to load users of a specific type (e.g., "customer" or "admin")
function loadUsers(type, overrideUrl = null) {
    const section = document.getElementById(`${type}-table-section`); // Get the section for the user type
    const rowsPerPage = document.getElementById(`rowsPerPage${capitalize(type)}`).value; // Get rows per page value

    section.innerHTML = loadingSpinner(); // Show a loading spinner while fetching data

    // Fetch user data from the server
    fetch(overrideUrl || `/users/${type}?rowsPerPage=${rowsPerPage}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' } // Indicate this is an AJAX request
    })
    .then(response => {
        if (response.ok) return response.text(); // If the response is OK, return the HTML
        throw new Error(`Failed to load ${type}s`); // Otherwise, throw an error
    })
    .then(html => {
        section.innerHTML = html; // Update the section with the fetched HTML
    })
    .catch(error => {
        handleError(section, error, type); // Handle any errors
    });
}

// Function to handle pagination link clicks
function handlePaginationClick(event) {
    const link = event.target.closest('.pagination a'); // Check if a pagination link was clicked
    if (link) {
        event.preventDefault(); // Prevent the default link behavior
        const section = link.closest('#customer-table-section') ? 'customer' : 'admin'; // Determine the user type
        loadUsers(section, link.href); // Load the users for the clicked page
    }
}

// Function to open the edit form modal and populate it with user data
function openEditForm(id, name, email, phone, address) {
    populateForm({ id, name, email, phone, address }); // Fill the form with user data
    closeModal('searchModal'); // Close the search modal if it's open
    removeBackdrop(); // Remove any leftover modal backdrop
    openModal('editUserModal'); // Open the edit user modal
}

// Function to populate the edit form with user data
function populateForm({ id, name, email, phone, address }) {
    document.getElementById('editUserId').value = id;
    document.getElementById('editUserName').value = name;
    document.getElementById('editUserEmail').value = email;
    document.getElementById('editUserPhone').value = phone;
    document.getElementById('editUserAddress').value = address;
}

// Function to close a modal by its ID
function closeModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        const modalInstance = bootstrap.Modal.getInstance(modalElement);
        if (modalInstance) modalInstance.hide();
    }
}

// Function to open a modal by its ID
function openModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        new bootstrap.Modal(modalElement).show();
    } else {
        console.error(`${modalId} not found in the DOM.`);
    }
}

// Function to remove any leftover modal backdrop
function removeBackdrop() {
    const backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) backdrop.remove();
}

// Function to return a loading spinner HTML
function loadingSpinner() {
    return `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>`;
}

// Function to handle errors and display an error message
function handleError(section, error, type) {
    console.error(error); // Log the error to the console
    section.innerHTML = `<div class="text-danger text-center">Error loading ${type}s.</div>`; // Show an error message
}

// Function to capitalize the first letter of a string
function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}