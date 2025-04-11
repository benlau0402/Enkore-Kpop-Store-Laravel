<article>
    <div class="user-management-con">
        <!-- Search Button to Open Modal -->
        <div class="user-management-sec1 mb-3">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#searchModal">
                Search Users
            </button>
        </div>

        <!-- Search Modal -->
        <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="searchModalLabel">Search Users</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Search Form -->
                        <form id="searchForm" class="d-flex align-items-center mb-3">
                            <input 
                                type="text" 
                                name="keyword" 
                                id="keyword" 
                                class="form-control me-2" 
                                placeholder="Search users..."
                            >
                            <select name="filter" id="filter" class="form-select me-2">
                                <option value="unfilter">No Filter</option>
                                <option value="name">Name</option>
                                <option value="email">Email</option>
                                <option value="phone">Phone</option>
                                <option value="address">Address</option>
                                <option value="role">Role</option>
                            </select>
                            <button type="button" id="searchButton" class="btn btn-primary">Search</button>
                        </form>

                        <!-- Display Search Results in a Table -->
                        <div id="searchResults" class="user-management-sec2">
                            <!-- The table will be dynamically inserted here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = '{{ csrf_token() }}';
        const currentUserId = '{{ auth()->user()->id }}';

        document.getElementById('searchButton').addEventListener('click', function () {
            const keyword = document.getElementById('keyword').value;
            const filter = document.getElementById('filter').value;

            fetch(`{{ route('user.search') }}?keyword=${encodeURIComponent(keyword)}&filter=${encodeURIComponent(filter)}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            })
            .then(response => response.json())
            .then(data => {
                const resultsDiv = document.getElementById('searchResults');
                resultsDiv.innerHTML = '';

                if (data.users.length > 0) {
                    let table = '<table class="table table-bordered"><thead><tr>';
                    table += '<th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Role</th><th>Actions</th>';
                    table += '</tr></thead><tbody>';

                                        data.users.forEach(user => {
                        if (user.name === 'SuperAdmin') return;
                    
                        table += `<tr>
                            <td>${user.name}</td>
                            <td>${user.email}</td>
                            <td>${user.phone ?? '-'}</td>
                            <td>${user.address ?? '-'}</td>
                            <td>${user.role}</td>
                            <td>`;
                    
                        if (user.id != currentUserId) {
                            table += `
                                <button class="btn btn-sm btn-primary" onclick="openEditForm('${user.id}', '${user.name}', '${user.email}', '${user.phone ?? ''}', '${user.address ?? ''}')">✒</button>
                                <form action="/users/${user.id}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-sm btn-danger">🚮</button>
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
            })
            .catch(error => console.error('Error:', error));
        });
    </script>
</article>
