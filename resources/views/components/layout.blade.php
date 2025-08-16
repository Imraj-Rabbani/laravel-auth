<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Authentication')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top ">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Laravel Project</a>

            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
    
                    <li>
                        <a class="nav-link" href="{{ route('show.users') }}">All Users</a>
                    </li>
    
                    @guest
                        <li>
                            <a class="nav-link" href="{{ route('post.login') }}">Login</a>
                        </li>
                        <li>
                            <a class="nav-link" href="{{ route('post.register') }}">Register</a>
                        </li>
                    @endguest
    
                    @auth
                        <li>
                            <span class="nav-link">{{ Auth::user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn nav-link border-0 bg-transparent">Logout</button>
                            </form>
                        </li>
                    @endauth
    
                </ul>
            </div>
        </div>
    </nav>
    <div class="mt-5 pt-5">
    </div>
    
    @yield('content')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>