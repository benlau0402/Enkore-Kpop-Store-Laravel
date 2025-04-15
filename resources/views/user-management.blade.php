<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('User Management') }}
    </h2>
  </x-slot>

  @include('components.edit-user-form')

  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 bg-white border-b border-gray-200">
        @include('user-search')

        <!-- Tabs -->
        <ul class="nav nav-tabs" id="userAdminTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="customer-tab" data-bs-toggle="tab" data-bs-target="#customer" type="button" role="tab">Customers</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="staff-tab" data-bs-toggle="tab" data-bs-target="#staff" type="button" role="tab">Staffs</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button" role="tab">Admins</button>
          </li>
        </ul>

        <!-- Tab Contents -->
        <div class="tab-content mt-4">
          <div class="tab-pane fade show active" id="customer" role="tabpanel">
            <div class="d-flex justify-content-end align-items-center">
              <label>Rows per page:</label>
              <select id="rowsPerPageCustomer" class="form-select form-select-sm ml-2" style="width: auto;">
                <option value="all" selected>All</option>
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="25">25</option>
              </select>
            </div>
            <div id="customer-table-section" class="text-center py-4">
              <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
            </div>
          </div>

          <div class="tab-pane fade" id="staff" role="tabpanel">
            <div class="d-flex justify-content-end align-items-center">
              <label>Rows per page:</label>
              <select id="rowsPerPageStaff" class="form-select form-select-sm ml-2" style="width: auto;">
                <option value="all" selected>All</option>
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="25">25</option>
              </select>
            </div>
            <div id="staff-table-section" class="text-center py-4">
              <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
            </div>
          </div>

          <div class="tab-pane fade" id="admin" role="tabpanel">
            <div class="d-flex justify-content-end align-items-center">
              <label>Rows per page:</label>
              <select id="rowsPerPageAdmin" class="form-select form-select-sm ml-2" style="width: auto;">
                <option value="all" selected>All</option>
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="25">25</option>
              </select>
            </div>
            <div id="admin-table-section" class="text-center py-4">
              <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/user-management.js') }}"></script>
</x-app-layout>