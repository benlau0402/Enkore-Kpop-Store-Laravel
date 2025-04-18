<x-header />

<style>
    .reviews {
        max-width: 800px;
        margin: 2rem auto;
        padding: 1rem;
        text-align: center;
        border: 1px solid #ddd;
        border-radius: 8px;
        background-color: #f9f9f9;
    }

    .review-list {
        margin-bottom: 2rem;
    }

    .review-card {
        margin-bottom: 1.5rem;
        padding: 1rem;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    /* Form group layout: label on left, input on right */
    .form-group {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
    }

    .form-group label {
        width: 150px;
        /* Fixed label width */
        text-align: left;
        margin-right: 1rem;
    }

    .form-group input,
    .form-group textarea {
        flex: 1;
    }
</style>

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
                    @csrf
                    <input type='hidden' name='productId' value='{{ $product->id }}'>
                    <input type='number' class='pd-quantity' name="quantity" min='1' value="1">
                    <button type='submit' class='btn' name='cartbtn'>Add to cart</button>
                </form>

                {{-- Display warnings if any --}}
                @if(!empty($warnings))
                <div class="alert alert-warning mt-3">
                    <span>
                        @foreach($warnings as $warning)
                        <div style="color: red; font-style: italic;">{{ $warning }}</div>
                        @endforeach
                    </span>
                </div>
                @endif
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
                </div>
            </div>
        </div>

        <!-- Reviews -->
        <div class="reviews">
            <h2>Product Reviews</h2>

            <!-- Reviews list -->
            <div class="review-list">
                @forelse($product->reviews as $review)
                <div class="review-card">
                    <p>
                        <strong>{{ $review->user->name }}</strong> &nbsp;
                        <span class="review-rating">Rating: {{ $review->rate }}/5</span>
                    </p>
                    <p class="review-content">{{ $review->review }}</p>

                    @can('update', $review)
                    <!-- Edit review form -->
                    <form action="{{ route('review.update', $review->id) }}" method="POST" class="review-update-form">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="rate_{{ $review->id }}">Rating (1-5):</label>
                            <input type="number" id="rate_{{ $review->id }}" name="rate" value="{{ $review->rate }}" min="1" max="5" required>
                        </div>
                        <div class="form-group">
                            <label for="review_{{ $review->id }}">Review:</label>
                            <textarea id="review_{{ $review->id }}" name="review" rows="2" required>{{ $review->review }}</textarea>
                        </div>
                        <button type="submit" class="btn">Update Review</button>
                    </form>
                    @endcan
                </div>
                @empty
                <p>No reviews yet. Be the first to leave one!</p>
                @endforelse
            </div>

            <!-- Submit Review Form -->
            @auth
            @php
            $hasReviewed = $product->reviews->contains('user_id', auth()->id());
            @endphp

            @unless($hasReviewed)
            <div class="review-form">
                <div style="text-align: left;">
                    <h3>Submit Your Review</h3>
                </div>
                <br>
                <form action="{{ route('review.store', $product->id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="rate">Rating (1-5):</label>
                        <input type="number" id="rate" name="rate" min="1" max="5" required>
                    </div>
                    <div class="form-group">
                        <label for="review">Review Content:</label>
                        <textarea id="review" name="review" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn">Submit Review</button>
                </form>
            </div>
            @else
            <p class="text-muted">You have already reviewed this product!</p>
            @endunless
            @else
            <p>Please <a href="{{ route('login') }}">login</a> to leave a review!</p>
            @endauth
        </div>
    </div>
</article>

<x-footer />