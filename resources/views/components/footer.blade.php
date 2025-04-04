<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        .content {
            flex: 1 0 auto;
        }
        footer {
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            padding: 20px;
            background: #f5f5f5;
        }
        .footer-con {
            margin-bottom: 20px;
        }
        .footer-nav {
            display: flex;
            gap: 40px;
            margin: 20px 0;
        }
        .footer-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer-nav a {
            text-decoration: none;
            color: inherit;
        }
        .legal {
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: right;
        }
    </style>
</head>
<body>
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
                    <li><a href="{{ route('products', ['category' => 2]) }}">iKON</a></li>
                    <li><a href="{{ route('products', ['category' => 1]) }}">LE SSERAFIM</a></li>
                    <li><a href="{{ route('products', ['category' => 3]) }}">NEWJEANS</a></li>
                </ul>
            </li>
        </ul>
        
        <div class="legal">
            <p>&copy; 2024 ENKORE KPOP STORE</p>
        </div>
    </footer>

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