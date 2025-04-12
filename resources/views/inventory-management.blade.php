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

    <!-- Include the Edit Inventory Form -->
    @include('components/edit-inventory-form')

    <!-- Include the Add Inventory Modal -->
    @include('components/add-inventory-modal')

    <!-- Include the Inventory Management JavaScript -->
    <script src="{{ asset('js/inventory-management.js') }}"></script>
</x-app-layout>