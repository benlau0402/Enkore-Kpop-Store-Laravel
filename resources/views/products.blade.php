<x-header/>

<article>
    <div class="products-con">
        <!-- Example hero/banner image -->
        <div class="products-sec1">
            @if($products->isNotEmpty())
                <img src="{{ asset($products->first()->img_group) }}" alt="{{ $products->first()->name }}">
            @else
                <img src="{{ asset('default-image.jpg') }}" alt="No products available">
            @endif
        </div>

        <!-- Top section with total product count and sort dropdown -->
        <div class="products-sec2">
            <p>{{ $products->count() }} Products</p>

        </div>

        <div class="products-sec3">
            @foreach($products as $product)
                <div class="products-container">
                    <a href="{{ route('product.show', $product->id) }}">
                        <img 
                            src="{{ asset($product->img_album) }}" 
                            alt="{{ $product->name }}"
                        >
                        <div class="product-name">
                            <p>{{ $product->name }}</p>
                        </div>
                        <div class="product-price">
                            <p>RM {{ number_format($product->price, 2) }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</article>

<x-footer/>
