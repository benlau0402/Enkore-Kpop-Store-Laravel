<x-header/>

<article>
    <div class="products-con">
        <!-- Example hero/banner image -->
        <div class="products-sec1">
            <!-- <img src="{{ asset('picture/newjeans/group-photo.jpg') }}" alt="Newjeans Group Photo"> -->
        </div>

        <!-- Top section with total product count and sort dropdown -->
        <div class="products-sec2">
            <p>{{ $searchProducts->count() }} Products</p>

        </div>

        <!-- Products listing -->
        <div class="products-sec3">
            @foreach($searchProducts as $product)
                <div class="products-container">
                    <!-- Product link/details -->
                    <a href="{{ route('product.show', $product->id) }}">
                        <!-- Use the product's image field here -->
                        <img 
                            src="{{ asset($product->img_album) }}" 
                            alt="{{ $product->name }}"
                        >
                        <div class="product-name">
                            <p>{{ $product->name }}</p>
                        </div>
                        <div class="product-price">
                            <!-- Format price to 2 decimals if desired -->
                            <p>RM {{ number_format($product->price, 2) }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</article>

<x-footer/>
