<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Product Catalog Management')</title>
   
    @yield('extra-styles')
</head>
<body>
    @if(Auth::check())
    <nav class="navbar">
        <div class="navbar-container">
            <h1> Product Catalog Management</h1>
            <ul class="nav-links">
                <li><a href="/products">Products</a></li>
                <li><a href="/products/create">Add Product</a></li>
                <li><strong>{{ Auth::user()->name }}</strong></li>
                <li>
                    <form method="POST" action="/logout" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>
    @endif

    <div class="container">
        @if($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif

        @if($message = Session::get('error'))
            <div class="alert alert-error">
                {{ $message }}
            </div>
        @endif

        @yield('content')
    </div>

    
</body>
</html>
