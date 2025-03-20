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
                <img src="{{ asset($item['image']) }}" width="50">
            </td>
            <td class="pd-name">
                <p>{{ $item['product_name'] }}</p>
            </td>
            @if ($isCart)
                <td>
                    <input type="number" min="1" name="quantity[]" value="{{ $item['quantity'] }}">
                    <a href="{{ route('cart.remove', $item['product_id']) }}">
                        <button class="remove">Remove</button>
                    </a>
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

@if ($isCart)
    <div class="button">
        <button type="submit" name="update">Update Cart</button>
    </div>
@endif
