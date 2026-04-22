<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UD WANGSA JAYA FOOD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #4e54c8, #8f94fb);
            color: white;
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 40px;
            font-size: 22px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            margin-bottom: 10px;
            display: block;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .logout-button {
            position: absolute;
            bottom: 30px;
            left: 20px;
            right: 20px;
        }

        .main-wrapper {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            padding: 30px;
        }

        footer {
            text-align: center;
            padding: 10px;
            background-color: #f8f9fa;
            color: #333;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>UD WANGSA JAYA FOOD</h2>
        <a href="{{ route('products.index') }}">🛍️ Products</a>
        <a href="{{ route('frontend.cart.index') }}">🛒 Cart</a>
        <a href="{{ route('frontend.history') }}">📜 History</a>

        <div class="logout-button">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-light w-100">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-wrapper">
        <div class="main-content">
            @yield('content')
        </div>

        <footer>
            © {{ date('Y') }} UD WANGSA JAYA FOOD. All rights reserved.
        </footer>
    </div>

</body>
</html>
