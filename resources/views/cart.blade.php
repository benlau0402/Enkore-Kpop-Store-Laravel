<x-header />

@php
$total = array_sum(array_map(function($item) { return $item['price'] * $item['quantity']; }, $cart));
@endphp

<article id="cart-container">
    <div class="cart-con">
        @if(Auth::check())
        @if(count($cart) > 0)

        <h1>Shopping Cart</h1>

        <form action="{{ route('cart.update') }}" method="post">
            @csrf
            @foreach($cart as $item)
            <input type="hidden" name="cartIds[]" value="{{ $item['productId'] }}">
            @endforeach

            <x-cart-table :items="$cart" :total="$total" :isCart="true" />

            <div class="button">
                <button type="submit">Update Cart</button>
            </div>

            {{-- Display warnings under the Update Cart button --}}
            @if(session('warnings'))
            <div class="alert alert-warning mt-3">
                <span>
                    @foreach(session('warnings') as $warning)
                    <div style="color: red; font-style: italic;">{{ $warning }}</div>
                    @endforeach
                </span>
            </div>
            @endif
        </form>

        <form action="{{ route('order') }}" method="post" class="button">
            @csrf
            <button type="submit">Place Order</button>
        </form>
        @else
        <h2>Your shopping cart is empty.</h2>
        @endif
        @else
        <h1>
            <a href="{{ route('login') }}" style="color: #007bff; text-decoration: underline;">
                Click this link to log in to access your cart.
            </a>
        </h1>
        @endif

    </div>
</article>

<x-footer />