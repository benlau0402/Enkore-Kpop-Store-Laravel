<x-header />

@php
    $history = [
        ['product_id' => 1, 'product_name' => 'Laptop XYZ', 'price' => 2500, 'quantity' => 1, 'image' => 'picture/lesserafim/easy/chaewon.jpeg'],
        ['product_id' => 2, 'product_name' => 'Wireless Mouse', 'price' => 50, 'quantity' => 2, 'image' => 'picture/lesserafim/easy/chaewon.jpeg'],
    ];

    $total = array_sum(array_map(function($item) {
        return $item['price'] * $item['quantity'];
    }, $history));
@endphp

<article>
    <div class="profile-con">
        <div class="cart-con">
            <h1>Purchase History</h1>

            @if(count($history) > 0)
                <x-cart-table :items="$history" :total="$total" :isCart="false" />
            @else
                <h2>Your purchase history is empty.</h2>
            @endif
        </div>
    </div>
</article>

<x-footer />
