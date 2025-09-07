@extends('layouts.app')

@section('title', 'Admin Login - Polda Jateng')

@section('content')
<style>
    .admin-login-container {
        background: linear-gradient(135deg, #1a365d 0%, #2d5a87 50%, #8B5A3C 100%);
        min-height: calc(100vh - 70px);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 70px;
        position: relative;
        overflow: hidden;
    }
    
    .admin-login-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        background-size: 50px 50px;
    }
    
    .login-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        width: 100%;
        max-width: 450px;
        padding: 0;
        overflow: hidden;
        position: relative;
        z-index: 1;
    }
    
    .login-header {
        background: linear-gradient(135deg, #8B5A3C, #A0522D);
        color: white;
        padding: 2rem;
        text-align: center;
        position: relative;
    }
    
    .login-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: repeating-linear-gradient(
            45deg,
            transparent,
            transparent 10px,
            rgba(255,255,255,0.05) 10px,
            rgba(255,255,255,0.05) 20px
        );
        animation: float 20s linear infinite;
    }
    
    @keyframes float {
        0% { transform: translate(-50%, -50%) rotate(0deg); }
        100% { transform: translate(-50%, -50%) rotate(360deg); }
    }
    
    .police-badge {
        width: 80px;
        height: 80px;
        background: #FFD700;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        border: 4px solid white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        position: relative;
        z-index: 2;
    }
    
    .police-badge i {
        font-size: 2.5rem;
        color: #8B5A3C;
    }
    
    .login-title {
        font-size: 1.5rem;
        font-weight: bold;
        margin: 0;
        position: relative;
        z-index: 2;
    }
    
    .login-subtitle {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-top: 0.5rem;
        position: relative;
        z-index: 2;
    }
    
    .login-form {
        padding: 2rem;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    
    .form-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f9fafb;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #8B5A3C;
        background: white;
        box-shadow: 0 0 0 3px rgba(139, 90, 60, 0.1);
    }
    
    .login-btn {
        width: 100%;
        background: linear-gradient(135deg, #8B5A3C, #A0522D);
        color: white;
        border: none;
        padding: 0.875rem 2rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .login-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(139, 90, 60, 0.3);
    }
    
    .login-btn:active {
        transform: translateY(0);
    }
    
    .error-alert {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }
    
    .security-note {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        padding: 1rem;
        border-radius: 10px;
        text-align: center;
        font-size: 0.85rem;
        margin-top: 1rem;
    }
</style>

<div class="admin-login-container">
    <div class="login-card">
        <!-- Header -->
        <div class="login-header">
            <div class="police-badge">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1 class="login-title">ADMIN POLDA</h1>
            <p class="login-subtitle">Sistem Pengaduan Masyarakat</p>
        </div>
        
        <!-- Form -->
        <div class="login-form">
            @if($errors->any())
                <div class="error-alert">
                    <strong>Login Gagal!</strong>
                    <ul style="margin: 0.5rem 0 0 1rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf
                
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope mr-2"></i>Email Address
                    </label>
                    <input type="email" 
                           class="form-input" 
                           id="email" 
                           name="email" 
                           placeholder="admin@polda.com"
                           value="{{ old('email') }}"
                           required>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <input type="password" 
                           class="form-input" 
                           id="password" 
                           name="password" 
                           placeholder="Masukkan password"
                           required>
                </div>
                
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    MASUK SISTEM
                </button>
            </form>
            
            <div class="security-note">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Area Terbatas:</strong> Akses hanya untuk petugas yang berwenang
            </div>
        </div>
    </div>
</div>
@endsection
