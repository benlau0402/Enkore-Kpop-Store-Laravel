<x-header/>

<article>
    <div class="pd-con">
        <div class="pd-sec1">
            <div class="pd-sec1-sub1">
                <img src="picture/newjeans/newjeans yearbook 22-23/album.jpg" alt="##">
            </div>

            <div class="pd-sec1-sub2">
                <h1>Newjeans</h1>
                <span class="price">
                    <h2 class>RM 100</h2>
                </span>
                <form action='backend/cart_update.php' method='POST'>
                    <!-- to post needed details to cart_update.php-->
                    <input type='hidden' name='productId' value='1'>
                    <input type='hidden' name='type' value='add'>
                    <input type='hidden' name='return_url' value='#'>
                    <input type='number' class='pd-quantity' min='1' max="10">
                    <button type='submit' class='btn' name='cartbtn'>Add to cart</button>
                </form>
            </div>
        </div>
    
        <div class="pd-sec2">
            <div class="pd-desc">
                <div class="pd-sec2-sub1">
                    <img src="picture/newjeans/newjeans yearbook 22-23/product-desc.jpg" alt="##">
                </div>

                <div class="pd-sec2-sub2">
                    <p>*Out box is to only protect contents inside therefore out box damage cannot be a reason for a return or exchange. Please take an un-boxing video in case of defective or missing contents inside.</p>
                    <br>
                    <p>NewJeans Yearbook 22-23</p>
                    <br>
                    <p>[Release date : Nov 10th, 2022]</p>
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