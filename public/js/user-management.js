document.addEventListener('DOMContentLoaded', () => {
    const modal = document.querySelector('.modal.show');
    if (modal) {
        const editModal = document.getElementById('editUserModal');
        new bootstrap.Modal(editModal).show();
    }

    const userTypes = ['customer', 'staff', 'admin'];
    userTypes.forEach(type => {
        loadUsers(type); // Load users for the type
        const rowsPerPageDropdown = document.getElementById(`rowsPerPage${capitalize(type)}`);
        rowsPerPageDropdown.addEventListener('change', () => loadUsers(type)); // Reload users when rows per page changes
    });

    document.addEventListener('click', handlePaginationClick);

    document.getElementById('searchButton').addEventListener('click', function () {
        const keyword = document.getElementById('keyword').value;
        const filter = document.getElementById('filter').value;

        fetchSearchResults(keyword, filter, csrfToken, currentUserId);
    });
});

function loadUsers(type, overrideUrl = null) {
    const section = document.getElementById(`${type}-table-section`); // Get the section for the user type
    const rowsPerPage = document.getElementById(`rowsPerPage${capitalize(type)}`).value; // Get rows per page value

    section.innerHTML = loadingSpinner(); // Show a loading spinner while fetching data

    // Fetch user data from the server
    fetch(overrideUrl || `/user-management/${type}?rowsPerPage=${rowsPerPage}`, {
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

function handlePaginationClick(event) {
    const link = event.target.closest('.pagination a'); // Check if a pagination link was clicked
    if (link) {
        event.preventDefault(); // Prevent the default link behavior

        // Determine the user type based on the closest section
        let section;
        if (link.closest('#customer-table-section')) {
            section = 'customer';
        } else if (link.closest('#staff-table-section')) {
            section = 'staff';
        } else if (link.closest('#admin-table-section')) {
            section = 'admin';
        }

        if (section) {
            loadUsers(section, link.href); // Load the users for the clicked page
        }
    }
}

function fetchSearchResults(keyword, filter, csrfToken, currentUserId) {
    fetch(`/user-management/search?keyword=${encodeURIComponent(keyword)}&filter=${encodeURIComponent(filter)}`, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    })    
    .then(response => response.json())
    .then(data => displaySearchResults(data, csrfToken, currentUserId))
    .catch(error => console.error('Error:', error));
}

// Function to display search results in the table format
function displaySearchResults(data, csrfToken, currentUserId) {
    const resultsDiv = document.getElementById('searchResults');
    resultsDiv.innerHTML = '';

    if (data.users.length > 0) {
        let table = '<table class="table table-bordered"><thead><tr>';
        table += '<th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Role</th><th>Actions</th>';
        table += '</tr></thead><tbody>';

        data.users.forEach(user => {
            if (user.role === 'superadmin') return;

            table += `<tr>
                <td>${user.name}</td>
                <td>${user.email}</td>
                <td>${user.phone ?? '-'}</td>
                <td>${user.address ?? '-'}</td>
                <td>${user.role}</td>
                <td>`;

            if (user.id !== currentUserId) {
                table += `
                    <button class="btn btn-sm btn-primary" onclick="openEditForm('${user.id}', '${user.name}', '${user.email}', '${user.phone ?? ''}', '${user.address ?? ''}', '${user.role}', '${user.role}')"> Edit </button>
                    <form action="/users/${user.id}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-sm btn-danger"> Delete </button>
                    </form>`;
            } else {
                table += `<span class="text-muted">N/A</span>`;
            }

            table += `</td></tr>`;
        });

        table += '</tbody></table>';
        resultsDiv.innerHTML = table;
    } else {
        resultsDiv.innerHTML = '<p>No users found.</p>';
    }
}

function openEditForm(id, name, email, phone, address, role = null, userType = null) {
    // Explicitly set userType to 'admin' if role is 'admin'
    if (role === 'admin') {
        userType = 'admin';
    } else if (role === 'staff') {
        userType = 'staff';
    } else if (role === 'customer') {
        userType = 'customer';
    }

    populateForm({ id, name, email, phone, address, role, userType });
    closeModal('searchModal');
    removeBackdrop();
    openModal('editUserModal');
}

function populateForm({ id, name, email, phone, address, role, userType }) {
    document.getElementById('editUserId').value = id;
    document.getElementById('editUserName').value = name;
    document.getElementById('editUserEmail').value = email;
    document.getElementById('editUserPhone').value = phone;
    const addressField = document.getElementById('editUserAddress');
    if (userType === 'admin' || userType === 'staff') {
        addressField.closest('.mb-3').style.display = 'none'; // Hide it
        addressField.removeAttribute('required');
        addressField.removeAttribute('name'); // 🔥 important: Laravel won’t validate it now
        addressField.value = ''; // Clear it
    } else {
        addressField.closest('.mb-3').style.display = ''; // Show it
        addressField.setAttribute('required', 'required');
        addressField.setAttribute('name', 'address'); // 🔥 restore it
        addressField.value = address;
    }
    

    const roleField = document.getElementById('editUserRole');
    if (roleField) {
        if (role) {
            roleField.value = role;
            roleField.closest('.mb-3').style.display = ''; // Show role field
        } else {
            roleField.closest('.mb-3').style.display = 'none'; // Hide role field
        }

        // Disable role selection if editing a customer
        if (userType === 'customer') {
            roleField.setAttribute('disabled', 'disabled');
        } else {
            roleField.removeAttribute('disabled');
        }
    }
}


function closeModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        const modalInstance = bootstrap.Modal.getInstance(modalElement);
        if (modalInstance) modalInstance.hide();
    }
}

function openModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        new bootstrap.Modal(modalElement).show();
    } else {
        console.error(`${modalId} not found in the DOM.`);
    }
}

function removeBackdrop() {
    const backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) backdrop.remove();
}

function loadingSpinner() {
    return `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>`;
}

function handleError(section, error, type) {
    console.error(error); // Log the error to the console
    section.innerHTML = `<div class="text-danger text-center">Error loading ${type}s.</div>`; // Show an error message
}

function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}