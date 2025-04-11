<table class="table table-bordered">
    <thead>
        <tr>
            <th>Album</th>
            <th>Name</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $product)
            <tr>
                <td>
                    @if($product->img_album)
                        <img src="{{ asset($product->img_album) }}" alt="{{ $product->name }}" class="img-fluid" style="max-width:80px;">
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category }}</td>
                <td>{{ $product->quantity }}</td>
                <td>{{ number_format($product->price, 2) }}</td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="openInventoryEditForm(
                        '{{ $product->id }}',
                        '{{ $product->name }}',
                        '{{ $product->category }}',
                        '{{ $product->quantity }}',
                        '{{ $product->price }}',
                        '{{ $product->img_album }}',
                        '{{ $product->img_desc }}',
                        '{{ $product->img_group }}'
                    )">Edit</button>
                    <form action="{{ route('inventory.destroy', $product->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this inventory item?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No products found</td>
            </tr>
        @endforelse
    </tbody>
</table>

@if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="mt-3 d-flex justify-content-end">
        {!! $products->withQueryString()->links('pagination::bootstrap-4') !!}
    </div>
@endif
