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