<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Layanan Pengaduan Masyarakat - Polda Jateng')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
        }
        
        /* Override any default styling */
        main {
            margin: 0;
            padding: 0;
            width: 100%;
        }
        
        /* Simple navbar styling */
        .main-navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            height: 70px;
            background: linear-gradient(135deg, #8B5A3C, #A0522D);
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            z-index: 1000;
            display: flex;
            align-items: center;
            padding: 0 1rem;
        }
        
        .main-navbar .nav-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        
        .main-navbar .nav-brand {
            position: absolute;
            left: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .main-navbar .nav-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .main-navbar a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .main-navbar a:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .main-navbar .btn-primary {
            background: #ff6b35;
            color: white;
            font-weight: 600;
        }
        
        .main-navbar .btn-primary:hover {
            background: #e55a30;
        }
        
        /* Reset any container padding */
        .container {
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
            max-width: none !important;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- NAVBAR - SISTEM PENGADUAN POLDA JATENG -->
    <nav class="main-navbar">
        <div class="nav-container">
            <!-- BRAND -->
            <div class="nav-brand">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                    <i class="fas fa-shield-alt text-amber-800 text-xl"></i>
                </div>
                <div>
                    <a href="{{ url('/') }}" class="text-lg font-bold text-white">
                        HUMAS POLDA JAWA TENGAH
                    </a>
                    <div class="text-xs text-yellow-100 hidden sm:block">Layanan Pengaduan Masyarakat</div>
                </div>
            </div>
            
            <!-- MENU DESKTOP & MOBILE -->
            <div class="nav-menu flex">
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'bg-white bg-opacity-20' : '' }}">
                    <i class="fas fa-home mr-2"></i>
                    <span class="hidden sm:inline">Beranda</span>
                </a>
                <a href="{{ route('pengaduan.create') }}" class="btn-primary {{ request()->routeIs('pengaduan.create') ? 'bg-opacity-80' : '' }}">
                    <i class="fas fa-edit mr-2"></i>
                    <span class="hidden sm:inline">BUAT PENGADUAN</span>
                </a>
                <a href="{{ route('admin.login') }}" class="{{ request()->routeIs('admin.login') ? 'bg-white bg-opacity-20' : '' }}">
                    <i class="fas fa-user mr-2"></i>
                    <span class="hidden sm:inline">Admin</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT AREA -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
