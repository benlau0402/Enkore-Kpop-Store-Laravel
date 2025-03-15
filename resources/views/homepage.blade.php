<x-header />
<article>
    <!-- For slider: display 2 posters -->
    <div class="slide-con">
        <div class="slide">
            <img src="{{ asset('picture/home/lesserafim-slide.png') }}" alt="LE SSERAFIM">
        </div>

        <div class="slide">
            <img src="{{ asset('picture/home/newjeans-slide.png') }}" alt="New Jeans">
        </div>
    </div>

    <div class="dot-con">
        <span class="dot" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
    </div>

    <br>

    <!-- For displaying best-selling products -->
    <section class="product">
        <h1>Best Selling</h1>
        <div class="pd-wrap">
            <img src="{{ asset('picture/home/back.png') }}" alt="Back Button" id="back-button">
            
            <div class="product-con">
                <div class="products-container">
                    <a href="#">
                        <img src="picture/newjeans/newjeans yearbook 22-23/album.jpg" alt="##">
                        <div class="product-name">
                            <p>Newjeans Yearbook 22-23</p>
                        </div>
                        <div class="product-price">
                            <p>RM 100</p>
                        </div>
                    </a>
                    <form action="#" method="POST">
                        @csrf
                        <input type="hidden" name="productId" value="1">
                        <input type="hidden" name="type" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="return_url" value="#">
                        <button type="submit" class="cart-button" name="cartbtn">Add to cart</button>
                    </form>
                </div>

                <div class="products-container">
                    <a href="#">
                        <img src="picture/newjeans/newjeans yearbook 22-23/album.jpg" alt="##">
                        <div class="product-name">
                            <p>Newjeans Yearbook 22-23</p>
                        </div>
                        <div class="product-price">
                            <p>RM 100</p>
                        </div>
                    </a>
                    <form action="#" method="POST">
                        @csrf
                        <input type="hidden" name="productId" value="1">
                        <input type="hidden" name="type" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="return_url" value="#">
                        <button type="submit" class="cart-button" name="cartbtn">Add to cart</button>
                    </form>
                </div>

                <div class="products-container">
                    <a href="#">
                        <img src="picture/newjeans/newjeans yearbook 22-23/album.jpg" alt="##">
                        <div class="product-name">
                            <p>Newjeans Yearbook 22-23</p>
                        </div>
                        <div class="product-price">
                            <p>RM 100</p>
                        </div>
                    </a>
                    <form action="#" method="POST">
                        @csrf
                        <input type="hidden" name="productId" value="1">
                        <input type="hidden" name="type" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="return_url" value="#">
                        <button type="submit" class="cart-button" name="cartbtn">Add to cart</button>
                    </form>
                </div>

                <div class="products-container">
                    <a href="#">
                        <img src="picture/newjeans/newjeans yearbook 22-23/album.jpg" alt="##">
                        <div class="product-name">
                            <p>Newjeans Yearbook 22-23</p>
                        </div>
                        <div class="product-price">
                            <p>RM 100</p>
                        </div>
                    </a>
                    <form action="#" method="POST">
                        @csrf
                        <input type="hidden" name="productId" value="1">
                        <input type="hidden" name="type" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="return_url" value="#">
                        <button type="submit" class="cart-button" name="cartbtn">Add to cart</button>
                    </form>
                </div>

                <div class="products-container">
                    <a href="#">
                        <img src="picture/newjeans/newjeans yearbook 22-23/album.jpg" alt="##">
                        <div class="product-name">
                            <p>Newjeans Yearbook 22-23</p>
                        </div>
                        <div class="product-price">
                            <p>RM 100</p>
                        </div>
                    </a>
                    <form action="#" method="POST">
                        @csrf
                        <input type="hidden" name="productId" value="1">
                        <input type="hidden" name="type" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="return_url" value="#">
                        <button type="submit" class="cart-button" name="cartbtn">Add to cart</button>
                    </form>
                </div>

                <div class="products-container">
                    <a href="#">
                        <img src="picture/newjeans/newjeans yearbook 22-23/album.jpg" alt="##">
                        <div class="product-name">
                            <p>Newjeans Yearbook 22-23</p>
                        </div>
                        <div class="product-price">
                            <p>RM 100</p>
                        </div>
                    </a>
                    <form action="#" method="POST">
                        @csrf
                        <input type="hidden" name="productId" value="1">
                        <input type="hidden" name="type" value="add">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="return_url" value="#">
                        <button type="submit" class="cart-button" name="cartbtn">Add to cart</button>
                    </form>
                </div>

            </div>

            <img src="{{ asset('picture/home/next.png') }}" alt="Next Button" id="next-button">
        </div>
    </section>
</article>

<script type="text/javascript" src="{{ asset('js/bestselling.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/slider.js') }}"></script>

<x-footer />