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
        // Reference to your user-management.js script
        const csrfToken = '{{ csrf_token() }}';
        const currentUserId = '{{ auth()->user()->id }}';
    </script>
</article>
