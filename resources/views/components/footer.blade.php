<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* Add this CSS to your existing styles */
        html, body {
            height: 100%;
            margin: 0;
        }
        .wrapper {
            min-height: 5%;
            display: flex;
            flex-direction: column;
        }
        .content {
            flex: 1;
        }
        .footer {
            /* Ensure the footer is at the bottom */
            flex-shrink: 0;
        }
    </style>
</head>
<body>
    <div class="wrapper" style="height: 30vh;">
        <footer class="footer" style="height: 30vh;">
            <div class="footer-con" style="height: 25%;">
                <a href="{{ route('homepage') }}">
                    <img id="logo-con" src="{{ asset('picture/logo/enkorelogo.png') }}" alt="ENKORE LOGO">
                </a>
            
                <p>LOCATION</p>
                <address>
                    Lot. 12, TRX Mall, 55188, Kuala Lumpur.
                </address>
            </div>
        
            <ul class="footer-nav" style="height: 25%;">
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
        
            <div class="legal" style="height: 50%; align-items: end;">
                <p>&copy; 2024 ENKORE KPOP STORE</p>
            </div>
        </footer>
    </div>

    @section('scripts')
        <script type="text/javascript" src="{{ asset('js/account.js') }}"></script>
        <script type="text/javascript" src="{{ asset('js/bestselling.js') }}"></script>
        <script type="text/javascript" src="{{ asset('js/hamburger.js') }}"></script>
        <script type="text/javascript" src="{{ asset('js/password.js') }}"></script>
        <script type="text/javascript" src="{{ asset('js/slider.js') }}"></script>
        <script type="text/javascript" src="{{ asset('js/sortby.js') }}"></script>
    @endsection
</body>
</html>