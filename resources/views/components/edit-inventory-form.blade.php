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