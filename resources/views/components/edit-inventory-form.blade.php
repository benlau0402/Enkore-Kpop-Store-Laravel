<div class="modal fade @if (session('modal') === 'editInventoryModal') show @endif" id="editInventoryModal" tabindex="-1" aria-labelledby="editInventoryModalLabel" aria-hidden="true" @if (session('modal') === 'editInventoryModal') style="display: block;" @endif>
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('inventory.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="editInventoryModalLabel">Edit Inventory Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editInventoryId" value="{{ old('id') }}">
                    
                    <!-- Name -->
                    <div class="mb-3">
                        <label for="editInventoryName" class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" id="editInventoryName" value="{{ old('name') }}" required>
                        @error('name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label for="editInventoryCategory" class="form-label">Category</label>
                        <select class="form-select" name="category" id="editInventoryCategory" required>
                            <option value="1" @if (old('category') == '1') selected @endif>iKON</option>
                            <option value="2" @if (old('category') == '2') selected @endif>LE SSERAFIM</option>
                            <option value="3" @if (old('category') == '3') selected @endif>NewJeans</option>
                        </select>
                    </div>

                    <!-- Quantity -->
                    <div class="mb-3">
                        <label for="editInventoryQuantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" id="editInventoryQuantity" value="{{ old('quantity') }}" required>
                    </div>

                    <!-- Price -->
                    <div class="mb-3">
                        <label for="editInventoryPrice" class="form-label">Price</label>
                        <input type="number" class="form-control" name="price" id="editInventoryPrice" value="{{ old('price') }}" step="0.01" required>
                    </div>

                    <!-- Image Album -->
                    <div class="mb-3">
                        <label for="editInventoryImgAlbum" class="form-label">Image Album</label>
                        <input type="file" class="form-control" name="img_album" id="editInventoryImgAlbum" accept="image/*" onchange="validateImageFile(this, 'editInventoryImgAlbumError')">
                        <span id="editInventoryImgAlbumError" class="text-danger d-none">Please upload a valid image file (jpg, jpeg, png).</span>
                    </div>
                    
                    <!-- Image Description -->
                    <div class="mb-3">
                        <label for="editInventoryImgDesc" class="form-label">Image Description</label>
                        <input type="file" class="form-control" name="img_desc" id="editInventoryImgDesc" accept="image/*" onchange="validateImageFile(this, 'editInventoryImgDescError')">
                        <span id="editInventoryImgDescError" class="text-danger d-none">Please upload a valid image file (jpg, jpeg, png).</span>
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