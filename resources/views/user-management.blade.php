<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Management') }}
        </h2>
    </x-slot>

    @include('components.edit-user-form')
    <script src="{{ asset('js/user-management.js') }}"></script>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
          <!-- Include the search bar -->
          @include('user-search')
          <!-- Tabs for Customer and Admin -->
          <ul class="nav nav-tabs" id="userAdminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="customer-tab" data-bs-toggle="tab" data-bs-target="#customer" type="button" role="tab" aria-controls="customer" aria-selected="true">Customers</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button" role="tab" aria-controls="admin" aria-selected="false">Admins</button>
            </li>
          </ul>

          <!-- Tab Content -->
          <div class="tab-content mt-3" id="userAdminTabsContent">
            <!-- Customer Table -->
            <div class="tab-pane fade show active" id="customer" role="tabpanel" aria-labelledby="customer-tab">
              <div class="table-responsive">
                  <table class="table table-bordered">
                      <thead>
                          <tr>
                              <th>Name</th>
                              <th>Email</th>
                              <th>Phone</th>
                              <th>Address</th>
                              <th>Actions</th>
                          </tr>
                      </thead>
                        <tbody>
                          @foreach ($users as $user)
                              @if ($user->role === 'customer')
                                  <tr>
                                      <td>{{ $user->name }}</td>
                                      <td>{{ $user->email }}</td>
                                      <td>{{ $user->phone }}</td>
                                      <td>{{ $user->address }}</td>
                                      <td>
                                          <button class="btn btn-primary btn-sm" onclick="openEditForm('{{ $user->id }}', '{{ $user->name }}', '{{ $user->email }}', '{{ $user->phone }}', '{{ $user->address }}')">✒</button>
                                          <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                              @csrf
                                              @method('DELETE')
                                              <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?')">🚮</button>
                                          </form>
                                      </td>
                                  </tr>
                              @endif
                          @endforeach
                      </tbody>
                  </table>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <div>
                    Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries
                </div>
                <div>
                    {{ $users->appends(['rowsPerPage' => request('rowsPerPage', 10)])->links() }}
                </div>
                <div class="d-flex justify-content-between align-items-center">
                  <!-- Laravel's pagination links styled with Bootstrap -->
                  <nav>
                    <ul class="pagination pagination-sm">
                      @if ($users->onFirstPage())
                          <li class="page-item disabled"><span class="page-link"><</span></li>
                      @else
                          <li class="page-item"><a class="page-link" href="{{ $users->previousPageUrl() }}">Previous</a></li>
                      @endif

                      @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                          <li class="page-item {{ $page == $users->currentPage() ? 'active' : '' }}">
                              <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                          </li>
                      @endforeach

                      @if ($users->hasMorePages())
                          <li class="page-item"><a class="page-link" href="{{ $users->nextPageUrl() }}">Next</a></li>
                      @else
                          <li class="page-item disabled"><span class="page-link">></span></li>
                      @endif
                    </ul>
                  </nav>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                      <select id="rowsPerPageUser" class="form-select form-select-sm" onchange="changeRowsPerPage('user')">
                        <option value="5" {{ request('userRowsPerPage', 10) == 5 ? 'selected' : '' }}>5 / page</option>
                        <option value="10" {{ request('userRowsPerPage', 10) == 10 ? 'selected' : '' }}>10 / page</option>
                        <option value="25" {{ request('userRowsPerPage', 10) == 25 ? 'selected' : '' }}>25 / page</option>
                        <option value="50" {{ request('userRowsPerPage', 10) == 50 ? 'selected' : '' }}>50 / page</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Admin Table -->
            <div class="tab-pane fade" id="admin" role="tabpanel" aria-labelledby="admin-tab">
              <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($users as $user)
                        @if ($user->role === 'admin')
                          <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->role }}</td>
                          </tr>
                        @endif
                      @endforeach
                    </tbody>
                </table>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <div>
                    Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries
                </div>
                <div>
                    {{ $users->appends(['rowsPerPage' => request('rowsPerPage', 10)])->links() }}
                </div>
                <div class="d-flex justify-content-between align-items-center">
                  <!-- Laravel's pagination links styled with Bootstrap -->
                  <nav>
                    <ul class="pagination pagination-sm">
                      @if ($users->onFirstPage())
                          <li class="page-item disabled"><span class="page-link"><</span></li>
                      @else
                          <li class="page-item"><a class="page-link" href="{{ $users->previousPageUrl() }}">Previous</a></li>
                      @endif

                      @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                          <li class="page-item {{ $page == $users->currentPage() ? 'active' : '' }}">
                              <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                          </li>
                      @endforeach

                      @if ($users->hasMorePages())
                          <li class="page-item"><a class="page-link" href="{{ $users->nextPageUrl() }}">Next</a></li>
                      @else
                          <li class="page-item disabled"><span class="page-link">></span></li>
                      @endif
                    </ul>
                  </nav>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                      <select id="rowsPerPageAdmin" class="form-select form-select-sm" onchange="changeRowsPerPage('admin')">
                        <option value="5" {{ request('adminRowsPerPage', 10) == 5 ? 'selected' : '' }}>5 / page</option>
                        <option value="10" {{ request('adminRowsPerPage', 10) == 10 ? 'selected' : '' }}>10 / page</option>
                        <option value="25" {{ request('adminRowsPerPage', 10) == 25 ? 'selected' : '' }}>25 / page</option>
                        <option value="50" {{ request('adminRowsPerPage', 10) == 50 ? 'selected' : '' }}>50 / page</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
    function changeRowsPerPage(tab) {
        const rowsPerPage = document.getElementById(`rowsPerPage${tab.charAt(0).toUpperCase() + tab.slice(1)}`).value;
        const url = new URL(window.location.href);
        url.searchParams.set(`${tab}RowsPerPage`, rowsPerPage); // Use tab-specific parameter
        url.searchParams.set('activeTab', tab); // Track the active tab
        window.location.href = url.toString();
    }

    // Ensure the correct tab is active on page load
    document.addEventListener('DOMContentLoaded', () => {
        const url = new URL(window.location.href);
        const activeTab = url.searchParams.get('activeTab') || 'user'; // Default to 'user' tab
        const activeTabButton = document.getElementById(`${activeTab}-tab`);
        if (activeTabButton) {
            activeTabButton.click(); // Activate the correct tab
        }
    });
    </script>
</x-app-layout>