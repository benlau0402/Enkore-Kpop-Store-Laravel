<x-header/>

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
                    <input type='hidden' name='type' value='add'>
                    <input type='hidden' name='return_url' value='#'>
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
                </div>
            </div>
        </div>
    </div>
</article>

<x-footer/>