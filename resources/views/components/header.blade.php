<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title", "My Website")</title>
    <link rel="stylesheet" href="{{ url('css/style.css') }}"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
    <script>
        $(document).ready(function(){
            var src = "{{ route('searchprodectajax') }}";
            $("#search_text").autocomplete({
                source: function(request, response){
                    $.ajax({
                        url: src,
                        data: { term: request.term },
                        dataType: "json",
                        success: function(data){
                            response(data);
                        },
                        error: function(xhr) {
                            console.log(xhr.responseText);
                        }
                    });
                },
                minLength: 1
            });

            // When a suggestion is clicked, submit the search form.
            $(document).on('click', '.ui-menu-item', function(){
                $('#search-form').submit();
            });
        });
    </script>
</head>
<body>
<header>
  <nav>
    <div class="top-nav">
      <div class="nav-sec1">
        <a href="{{ route('homepage') }}">
          <img id="logo-con" src="{{ asset('picture/logo/enkorelogo.png') }}" alt="ENKORE LOGO">
        </a>
      </div>

      <div class="nav-sec5">
        <!-- Updated form action to use route 'search' -->
        <form action="{{ route('search') }}" id="search-form" method="GET" class="search-bar">
          @csrf
          <input type="text" name="search_product" id="search_text" value="" placeholder="Search your product" />
          <button type="submit">
            <i class="fa fa-search"></i>
          </button>
        </form>
      </div>
        
        <div class="nav-sec3">
          <ul>
            <li>
                                                       <!-- Updated dropdown menu for authenticated users -->
                            @auth
                            <div class="dropdown">
                                <img src="{{ asset('picture/logo/login-logo.png') }}" alt="Login logo">
                                <div class="drop-down-menu" style="top: 65%; left: 0%; width: 30vw; background-color: #60b3d1;">
                                    <ul class="space-y-1 mt-3">
                                        <li><a href="{{ route('profile') }}">My account</a></li>
                                        @if(Auth::user()->role === 'admin') <!-- Check if the user is an admin -->
                                            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                        @endif
                                        <li><a href="{{ route('purchase') }}">My purchase</a></li>
                                        <li>
                                            <!-- Authentication -->
                                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                                @csrf
                                                <a href="{{ route('logout') }}" 
                                                   onclick="event.preventDefault(); this.closest('form').submit();" 
                                                   style="cursor: pointer;">
                                                    Log Out
                                                </a>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            @else
                            <div class="dropdown">
                                <img src="{{ asset('picture/logo/login-logo.png') }}" alt="Login logo">
                                <div class="drop-down-menu" style="top: 65%; left: 0%; background-color: #60b3d1;">
                                    <ul>
                                        <li><a href="{{ route('login') }}">Login</a></li>
                                        <li><a href="{{ route('register') }}">Register</a></li>
                                    </ul>
                                </div>
                            </div>
                            @endauth
            </li>
          </ul>
        </div>

      <div class="nav-sec4">
        <a href="{{ route('cart') }}">
          <img src="{{ asset('picture/logo/shopping-bag.png') }}" alt="Shopping bag logo">
        </a>
      </div>
    </div>

    <div class="nav-sec2">
      <ul>
        <li><a href="{{ route('homepage') }}">HOME</a></li>
        <li>SHOP
          <div class="drop-down-menu">
            <ul>
              <li><a href="{{ route('products', ['category' => 2]) }}">iKON</a></li>
              <li><a href="{{ route('products', ['category' => 1]) }}">LE SSERAFIM</a></li>
              <li><a href="{{ route('products', ['category' => 3]) }}">NEWJEANS</a></li>
            </ul>
          </div>
        </li>
        <li><a href="{{ route('aboutus') }}">ABOUT US</a></li>
        <li><a href="{{ route('contactus') }}">CONTACT US</a></li>
      </ul>
    </div>
  </nav>
</header>
