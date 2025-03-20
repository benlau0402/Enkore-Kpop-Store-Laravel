<x-header />

@php
    $cart = [
        ['product_id' => 1, 'product_name' => 'Laptop XYZ', 'price' => 2500, 'quantity' => 1, 'image' => 'picture/lesserafim/easy/chaewon.jpeg'],
        ['product_id' => 2, 'product_name' => 'Wireless Mouse', 'price' => 50, 'quantity' => 2, 'image' => 'picture/lesserafim/easy/chaewon.jpeg'],
    ];

    $total = array_sum(array_map(function($item) { return $item['price'] * $item['quantity']; }, $cart));
@endphp

<article id="cart-container">
    <div class="cart-con">
        <h1>Shopping Cart</h1>

        @if(count($cart) > 0)
            <form action="{{ route('cart.update') }}" method="post">
                @csrf
                <x-cart-table :items="$cart" :total="$total" :isCart="true" />
            </form>

            <form action="{{ route('cart.order') }}" method="post" class="button">
                @csrf
                <button type="submit" >Place Order</button>
            </form>
        @else
            <h2>Your shopping cart is empty.</h2>
        @endif
    </div>
</article>

<x-footer />
