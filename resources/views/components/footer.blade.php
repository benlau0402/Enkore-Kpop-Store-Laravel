<footer class="footer">
    <div class="footer-con">
        <a href="{{ route('homepage') }}">
            <img id="logo-con" src="{{ asset('picture/logo/enkorelogo.png') }}" alt="ENKORE LOGO">
        </a>
    
        <p>LOCATION</p>
        <address>
            Lot. 12, TRX Mall, 55188, Kuala Lumpur.
        </address>
    </div>
  
    <ul class="footer-nav">
        <li class="nav1">
            <p class="nav1-title">COMPANY</p>
            <ul class="nav-1ul">
                <li><a href="{{ route('aboutus') }}">About Us</a></li>
                <li><a href="{{ route('contactus') }}">Contact Us</a></li>
                <li><a href="mailto:hello@kpopmerch.com">Email Us</a></li>
            </ul>
        </li>

        <li class="nav2">
            <p class="nav2-title">SHOP</p>
            <ul class="nav2-ul">
                <li><a href="{{ route('products', ['categoryId' => 2]) }}">iKON</a></li>
                <li><a href="{{ route('products', ['categoryId' => 1]) }}">LE SSERAFIM</a></li>
                <li><a href="{{ route('products', ['categoryId' => 3]) }}">NEWJEANS</a></li>
            </ul>
        </li>
    </ul>
 
    <div class="legal">
        <p>&copy; 2024 ENKORE KPOP STORE</p>
    </div>
</footer>

@section('scripts')
    <script type="text/javascript" src="{{ asset('script/account.js') }}"></script>
    <script type="text/javascript" src="{{ asset('script/bestselling.js') }}"></script>
    <script type="text/javascript" src="{{ asset('script/hamburger.js') }}"></script>
    <script type="text/javascript" src="{{ asset('script/password.js') }}"></script>
    <script type="text/javascript" src="{{ asset('script/slider.js') }}"></script>
    <script type="text/javascript" src="{{ asset('script/sortby.js') }}"></script>
@endsection