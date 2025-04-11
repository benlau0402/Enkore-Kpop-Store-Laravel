<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Inventory Management') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">

                <!-- Top Controls -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <!-- Search Button -->
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#inventorySearchModal">
                            Search Inventory
                        </button>
                    </div>
                    <div>
                        <!-- Add Product Button -->
                        <button type="button" class="btn btn-success" id="addProductButton">
                            Add Product
                        </button>
                    </div>
                </div>

                <!-- Inventory Table Controls -->
                <div class="d-flex justify-content-end align-items-center mb-3">
                    <label>Rows per page:</label>
                    <select id="rowsPerPageInventory" class="form-select form-select-sm ml-2" style="width: auto;">
                        <!-- Default to "All" -->
                        <option value="all" selected>All</option>
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                    </select>
                </div>

                <!-- Inventory Table Section (AJAX loaded) -->
                <div id="inventory-table-section" class="text-center py-4" style="position: relative; pointer-events: auto;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Include the Inventory Search Modal -->
    @include('inventory-search')

    <!-- Edit Inventory Modal (with additional image fields) -->
    <div class="modal fade" id="editInventoryModal" tabindex="-1" aria-labelledby="editInventoryModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form action="{{ route('inventory.update') }}" method="POST">
              @csrf
              <div class="modal-header">
                  <h5 class="modal-title" id="editInventoryModalLabel">Edit Inventory Item</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                  <input type="hidden" name="id" id="editInventoryId">
                  
                  <!-- Name -->
                  <div class="mb-3">
                      <label for="editInventoryName" class="form-label">Name</label>
                      <input type="text" class="form-control" name="name" id="editInventoryName" required>
                  </div>
                  
                  <!-- Category -->
                  <div class="mb-3">
                      <label for="editInventoryCategory" class="form-label">Category</label>
                      <input type="text" class="form-control" name="category" id="editInventoryCategory">
                  </div>
                  
                  <!-- Quantity -->
                  <div class="mb-3">
                      <label for="editInventoryQuantity" class="form-label">Quantity</label>
                      <input type="number" class="form-control" name="quantity" id="editInventoryQuantity" required>
                  </div>
                  
                  <!-- Price -->
                  <div class="mb-3">
                      <label for="editInventoryPrice" class="form-label">Price</label>
                      <input type="number" class="form-control" name="price" id="editInventoryPrice" step="0.01" required>
                  </div>
                  
                  <!-- Image Album -->
                  <div class="mb-3">
                      <label for="editInventoryImgAlbum" class="form-label">Image Album</label>
                      <input type="text" class="form-control" name="img_album" id="editInventoryImgAlbum">
                  </div>
                  
                  <!-- Image Description -->
                  <div class="mb-3">
                      <label for="editInventoryImgDesc" class="form-label">Image Description</label>
                      <input type="text" class="form-control" name="img_desc" id="editInventoryImgDesc">
                  </div>
                  
                  <!-- Image Group -->
                  <div class="mb-3">
                      <label for="editInventoryImgGroup" class="form-label">Image Group</label>
                      <input type="text" class="form-control" name="img_group" id="editInventoryImgGroup">
                  </div>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-primary">Save changes</button>
              </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Add Inventory Modal (Add Product Function) -->
    <div class="modal fade" id="addInventoryModal" tabindex="-1" aria-labelledby="addInventoryModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form action="{{ route('inventory.store') }}" method="POST">
              @csrf
              <div class="modal-header">
                  <h5 class="modal-title" id="addInventoryModalLabel">Add New Product</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                  <!-- Name -->
                  <div class="mb-3">
                      <label for="addInventoryName" class="form-label">Name</label>
                      <input type="text" class="form-control" name="name" id="addInventoryName" required>
                  </div>
                  
                  <!-- Category -->
                  <div class="mb-3">
                      <label for="addInventoryCategory" class="form-label">Category</label>
                      <input type="text" class="form-control" name="category" id="addInventoryCategory">
                  </div>
                  
                  <!-- Quantity -->
                  <div class="mb-3">
                      <label for="addInventoryQuantity" class="form-label">Quantity</label>
                      <input type="number" class="form-control" name="quantity" id="addInventoryQuantity" required>
                  </div>
                  
                  <!-- Price -->
                  <div class="mb-3">
                      <label for="addInventoryPrice" class="form-label">Price</label>
                      <input type="number" class="form-control" name="price" id="addInventoryPrice" step="0.01" required>
                  </div>
                  
                  <!-- Image Album -->
                  <div class="mb-3">
                      <label for="addInventoryImgAlbum" class="form-label">Image Album</label>
                      <input type="text" class="form-control" name="img_album" id="addInventoryImgAlbum">
                  </div>
                  
                  <!-- Image Description -->
                  <div class="mb-3">
                      <label for="addInventoryImgDesc" class="form-label">Image Description</label>
                      <input type="text" class="form-control" name="img_desc" id="addInventoryImgDesc">
                  </div>
                  
                  <!-- Image Group -->
                  <div class="mb-3">
                      <label for="addInventoryImgGroup" class="form-label">Image Group</label>
                      <input type="text" class="form-control" name="img_group" id="addInventoryImgGroup">
                  </div>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-success">Add Product</button>
              </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Include the Inventory Management JavaScript -->
    <script src="{{ asset('js/inventory-management.js') }}"></script>
</x-app-layout>
