<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Polda Jateng')</title>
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
            background: #f5f5f5;
        }
        
        /* Admin Navbar */
        .admin-navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            height: 70px;
            background: linear-gradient(135deg, #1a202c, #2d3748);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            z-index: 1000;
            display: flex;
            align-items: center;
            padding: 0 1rem;
        }
        
        .admin-navbar .nav-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .admin-badge {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        
        .admin-badge i {
            font-size: 1.5rem;
            color: #1a202c;
        }
        
        .admin-title {
            color: white;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .admin-subtitle {
            color: #cbd5e0;
            font-size: 0.8rem;
        }
        
        .admin-nav-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .admin-nav-item {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .admin-nav-item:hover {
            background: rgba(255,255,255,0.1);
            text-decoration: none;
            color: white;
        }
        
        .admin-nav-item.active {
            background: rgba(255,255,255,0.2);
        }
        
        .admin-user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: white;
        }
        
        .admin-user-name {
            font-size: 0.9rem;
            color: #cbd5e0;
        }
        
        .admin-logout-btn {
            background: linear-gradient(135deg, #e53e3e, #c53030);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .admin-logout-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(229, 62, 62, 0.3);
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .admin-user-name {
                display: none;
            }
            
            .admin-nav-menu {
                gap: 0.5rem;
            }
            
            .admin-nav-item span {
                display: none;
            }
            
            .admin-title {
                font-size: 1rem;
            }
            
            .admin-subtitle {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- ADMIN NAVBAR -->
    <nav class="admin-navbar">
        <div class="nav-container">
            <!-- Brand -->
            <div class="admin-brand">
                <div class="admin-badge">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <div class="admin-title">ADMIN HUMAS POLDA JATENG</div>
                    <div class="admin-subtitle">Panel Laporan Masyarakat</div>
                </div>
            </div>
            
            <!-- Navigation Menu -->
            <div class="admin-nav-menu">
                <a href="{{ route('admin.dashboard') }}" 
                   class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="{{ route('admin.laporan') }}" 
                   class="admin-nav-item {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                    <i class="fas fa-list"></i>
                    <span>Laporan</span>
                </a>
                
                <a href="{{ url('/') }}" 
                   class="admin-nav-item" 
                   title="Lihat Website Publik">
                    <i class="fas fa-external-link-alt"></i>
                    <span>Website</span>
                </a>
            </div>
            
            <!-- User Info & Logout -->
            <div class="admin-user-info">
                <div class="admin-user-name">
                    <i class="fas fa-user-shield mr-2"></i>
                    {{ Auth::guard('admin')->user()->name }}
                </div>
                
                <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="admin-logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main style="margin-top: 70px; min-height: calc(100vh - 70px);">
        @yield('content')
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>