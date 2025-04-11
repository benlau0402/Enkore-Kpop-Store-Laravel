<div class="modal fade" id="inventorySearchModal" tabindex="-1" aria-labelledby="inventorySearchModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="inventorySearchModalLabel">Search Inventory</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Search Form -->
        <form id="inventorySearchForm" class="d-flex align-items-center mb-3">
          <input 
            type="text" 
            name="keyword" 
            id="inventoryKeyword" 
            class="form-control me-2" 
            placeholder="Search inventory items..."
          >
          <select name="filter" id="inventoryFilter" class="form-select me-2">
            <option value="unfilter">No Filter</option>
            <option value="name">Product Name</option>
            <option value="category">Category</option>
          </select>
          <button type="button" id="inventorySearchButton" class="btn btn-primary">Search</button>
        </form>

        <!-- Search Results -->
        <div id="inventorySearchResults">
          <!-- The results table will be dynamically inserted here -->
        </div>
      </div>
    </div>
  </div>
</div>
