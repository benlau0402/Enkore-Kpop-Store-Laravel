<x-header/>
<article>
    <div class='products-con'>
        <div class='products-sec1'>
            <img src="{{ asset('picture/newjeans/group-photo.jpg') }}" alt="Newjeans Group Photo">
        </div>

    <div class='products-sec2'>
        <p>4 Products</p>
        <label class='sortby'>
        Sort By
            <select id='sort-product' name='sort' onchange='sortProducts()'>
                <option value='alphabetical-a-to-z'>Alphabetical A-Z</option>
                <option value='alphabetical-z-to-a'>Alphabetical Z-A</option>
                <option value='highest-price'>Highest Price</option>
                <option value='lowest-price'>Lowest Price</option>
            </select>
        </label>
    </div>
       
    <div class='products-sec3'>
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
</article>

<x-footer/>