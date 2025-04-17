<div class="modal fade @if (session('modal') === 'addInventoryModal') show @endif" id="addInventoryModal" tabindex="-1" aria-labelledby="addInventoryModalLabel" aria-hidden="true" @if (session('modal')==='addInventoryModal' ) style="display: block;" @endif>
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('inventory.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addInventoryModalLabel">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Name -->
                    <div class="mb-3">
                        <label for="addInventoryName" class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" id="addInventoryName" value="{{ old('name') }}" required>
                        @error('name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label for="addInventoryCategory" class="form-label">Category</label>
                        <select class="form-select" name="category" id="addInventoryCategory" required>
                            <option value="1">iKON</option>
                            <option value="2">LE SSERAFIM</option>
                            <option value="3">NewJeans</option>
                        </select>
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
                        <input type="file" class="form-control" name="img_album" id="addInventoryImgAlbum" accept="image/*" required onchange="validateImageFile(this, 'addInventoryImgAlbumError')">
                        <span id="addInventoryImgAlbumError" class="text-danger d-none">Please upload a valid image file (jpg, jpeg, png).</span>
                    </div>

                    <!-- Image Description -->
                    <div class="mb-3">
                        <label for="addInventoryImgDesc" class="form-label">Image Description</label>
                        <input type="file" class="form-control" name="img_desc" id="addInventoryImgDesc" accept="image/*" required onchange="validateImageFile(this, 'addInventoryImgDescError')">
                        <span id="addInventoryImgDescError" class="text-danger d-none">Please upload a valid image file (jpg, jpeg, png).</span>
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