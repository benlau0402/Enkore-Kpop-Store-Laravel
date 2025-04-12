<x-header />

<article>
    <div class="pd-con">
        <div class="pd-sec1">
            <div class="pd-sec1-sub1">
                {{-- Main product image --}}
                <img src="{{ asset($product->img_album) }}" alt="{{ $product->name }}">
            </div>

            <div class="pd-sec1-sub2">
                <h1>{{ $product->name }}</h1>
                <span class="price">
                    <h2>RM {{ number_format($product->price, 2) }}</h2>
                </span>
                <form action="{{ route('cart.add') }}" method='POST'>
                    <!-- to post needed details to cart.blade.php-->
                    @csrf
                    <input type='hidden' name='productId' value='{{ $product->id }}'>
                    <input type='number' class='pd-quantity' name="quantity" min='1' value="1">
                    <button type='submit' class='btn' name='cartbtn'>Add to cart</button>
                </form>
            </div>
        </div>

        <div class="pd-sec2">
            <div class="pd-desc">
                <div class="pd-sec2-sub1">
                    @if($product->img_desc)
                    <img src="{{ asset($product->img_desc) }}" alt="{{ $product->name }} Details">
                    @endif
                </div>

                <div class="pd-sec2-sub2">
                    <p>*Out box is to only protect contents inside therefore out box damage cannot be a reason for a return or exchange. Please take an un-boxing video in case of defective or missing contents inside.</p>
                    <br>
                    <p>{{ $product->name }}</p>
                    <br>
                    <p>[Release date: {{ $product->release_date ?? 'N/A' }}]</p>
                    <br>
                    <p>[Album Information & Contents]</p>
                    <ul>
                        <li>Lyrics</li>
                        <li>Photocard</li>
                        <li>QR Card</li>
                        <li>Outbox</li>
                        <li>Photo Bundle</li>
                        <li>Bunnies Camp Photobook</li>
                        <li>Bunnies Camp Handbook</li>
                        <li>Letters to Bunnies</li>
                        <li>Polaroid Book</li>
                        <li>Photo Zine</li>
                        <li>Photocards</li>
                        <li>Photosticker pack</li>
                        <li>Digital Code Card</li>
                        <li>Index sticker</li>
                    </ul>

                    @if (Auth::check())
                    <form action="{{ route('review.store', $product->id) }}" method="POST">
                        @csrf
                        <label for="rate">Rating (1-5):</label>
                        <input type="number" name="rate" min="1" max="5" required>
                        <br>
                        <label for="review">Write a review:</label>
                        <textarea name="review" rows="1"></textarea>

                        <button type="submit">Submit Review</button>
                    </form>
                    @endif

                    <h2>Product Reviews</h2>
                    @foreach($product->reviews as $review)
                    <div class="review-card" style="justify-items: left;">
                        <div>
                            <strong>{{ $review->user->name }}</strong> 
                            <br>rated: {{ $review->rate }}/5
                            <p>{{ $review->review }}</p>
                        </div>
                        @can('update', $review)
                        <!-- Edit form for the logged-in user -->
                        <form action="{{ route('review.update', $review->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <label>Edit your review:</label>
                            <input type="number" name="rate" value="{{ $review->rate }}" min="1" max="5" required>
                            <textarea name="review">{{ $review->review }}</textarea>
                            <button type="submit">Update Review</button>
                        </form>
                        @endcan
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</article>

<x-footer />