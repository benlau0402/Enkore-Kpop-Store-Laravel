<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title")</title>
    <link rel="stylesheet" href="{{url('css/style.css')}}"/>
</head>

<header>
    <nav>
        <div class="nav-sec1">
            <a href="{{ route('homepage') }}">
                <img id="logo-con" src="{{ asset('picture/logo/enkorelogo.png') }}" alt="ENKORE LOGO">
            </a>
        </div>

        <div class="nav-sec2">
            <ul>
                <li><a href="{{ route('homepage') }}">HOME</a></li>
                <li>SHOP
                    <div class="drop-down-menu">
                        <ul>
                            <li><a href="{{ route('products', ['categoryId' => 2]) }}">iKON</a></li>
                            <li><a href="{{ route('products', ['categoryId' => 1]) }}">LE SSERAFIM</a></li>
                            <li><a href="{{ route('products', ['categoryId' => 3]) }}">NEWJEANS</a></li>
                        </ul>
                    </div>
                </li>
                <li><a href="{{ route('aboutus') }}">ABOUT US</a></li>
                <li><a href="{{ route('contactus') }}">CONTACT US</a></li>
            </ul>
        </div>

                <div class="nav-sec3">
            <ul>
                <li>
                    @auth
                        <!-- If the user is logged in -->
                        <div class="dropdown">
                            <img src="{{ asset('picture/logo/login-logo.png') }}" alt="Login logo">
                            <div class="drop-down-menu" style="top: 65%; left: 0%;">
                                <ul>
                                    <li><a href="{{ route('profile') }}">My account</a></li>
                                    <li><a href="{{ route('purchase') }}">My purchase</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}" style="display: flex;">
                                            @csrf
                                            <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0; font: inherit;">
                                                Log Out
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    @else
                        <!-- If the user is not logged in -->
                        <a href="{{ route('login') }}">
                            <img src="{{ asset('picture/logo/login-logo.png') }}" alt="Login logo">
                        </a>
                    @endauth
                </li>
            </ul>
        </div>

        <div class="nav-sec4">
            <a href="{{ route('cart') }}">
                <img src="{{ asset('picture/logo/shopping-bag.png') }}" alt="Shopping bag logo">
            </a>
        </div>
    </nav>
</header>
