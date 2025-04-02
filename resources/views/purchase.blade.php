<x-header />

<article>
    <div class="profile-con">
        <div class="cart-con">
            <h1>Purchase History</h1>

            @if(count($history) > 0)
                @php
                    $total = 0;
                    $items = [];
                @endphp
                
                @foreach ($history as $order)

                    @foreach ($order['items'] as $item)
                        @php
                            $total += $item['price'] * $item['quantity'];
                            $items[] = $item;
                        @endphp
                    @endforeach

                @endforeach

                <!-- Render the cart table once after processing all orders -->
                <x-cart-table :items="$items" :total="$total" :isCart="false" />
            @else
                <h2>Your purchase history is empty.</h2>
            @endif
        </div>
    </div>
</article>

<x-footer />
