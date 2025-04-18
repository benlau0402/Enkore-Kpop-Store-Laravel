<table>
    <tr>
        <th colspan="2">Product</th>
        <th class="pd-quantity">Quantity</th>
        <th>Price</th>
        <th class="pd-total-price">Total</th>
    </tr>

    @foreach ($items as $item)
        <tr>
            
            <td class="pd-img">
                <a href="{{ route('product.show', ['id' => $item['productId']]) }}">
                    <img src="{{ asset($item['image']) }}" width="50">
                </a>
            </td>
            <td class="pd-name">
                <p>{{ $item['productName'] }}</p>
            </td>
            @if ($isCart)
                <td>
                    <input type="number" min="0" name="quantity[]" value="{{ $item['quantity'] }}">
                </td>
            @else
                <td class="pd-quantity">
                    <p>{{ $item['quantity'] }}</p>
                </td>
            @endif
            
            <td class="pd-price">
                <p>RM{{ number_format($item['price'], 2) }}</p>
            </td>
            <td class="pd-total-price">
                <p>RM{{ number_format($item['price'] * $item['quantity'], 2) }}</p>
            </td>
        </tr>
    @endforeach
</table>

<div class="subtotal">
    <span class="text">Total</span>
    <span class="price">RM{{ number_format($total, 2) }}</span>
</div>


