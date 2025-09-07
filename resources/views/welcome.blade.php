@extends('layouts.app')

@section('content')
<style>
    .hero-section {
        background: linear-gradient(rgba(0, 32, 63, 0.8), rgba(0, 32, 63, 0.8)), url('/img/humas.jpg');
        background-size: cover;
        background-position: center;
        min-height: 100vh;
        display: flex;
        align-items: center;
        color: white;
        position: relative;
        margin: 0;
        padding: 0;
        margin-top: -70px;
        padding-top: 70px;
    }
    
    .hero-content {
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem;
    }
    
    .hero-title {
        font-size: 3rem;
        font-weight: bold;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
    
    .hero-subtitle {
        font-size: 1.25rem;
        margin-bottom: 2rem;
        line-height: 1.8;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    }
    
    .cta-button {
        background: linear-gradient(45deg, #3b82f6, #1d4ed8);
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        display: inline-block;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
        border: none;
    }
    
    .cta-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(59, 130, 246, 0.4);
        text-decoration: none;
        color: white;
    }
    
    .features-section {
        padding: 4rem 0;
        background: linear-gradient(135deg, #1a365d 0%, #2d5a87 50%, #8B5A3C 100%);
        position: relative;
        overflow: hidden;
    }
    
    .features-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        background-size: 50px 50px;
    }
    
    .feature-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        text-align: center;
        margin-bottom: 2rem;
        transition: transform 0.3s ease;
        position: relative;
        z-index: 1;
    }
    
    .feature-card:hover {
        transform: translateY(-5px);
    }
    
    .feature-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #8B5A3C, #A0522D);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: white;
        font-size: 2rem;
        border: 4px solid #FFD700;
        box-shadow: 0 4px 15px rgba(139, 90, 60, 0.3);
    }
    
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2rem;
        }
        .hero-subtitle {
            font-size: 1rem;
        }
    }
</style>

<!-- Hero Section - Full Screen -->
<div class="hero-section w-full">
    <div class="hero-content w-full">
        <h1 class="hero-title">Layanan Pengaduan Masyarakat</h1>
        <h2 class="text-2xl mb-4">Humas Polda Jawa Tengah</h2>
        <p class="hero-subtitle">
            Kami menghargai partisipasi Anda dalam menjaga keamanan dan ketertiban. 
            Setiap pengaduan yang Anda sampaikan akan ditangani dengan serius dan kerahasiaan Anda akan dijaga.
        </p>
        <a href="{{ route('pengaduan.create') }}" class="cta-button">
            Mulai Pengaduan Sekarang
        </a>
    </div>
</div>

<!-- Features Section -->
<div class="features-section w-full">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12" style="position: relative; z-index: 1;">
            <h2 class="text-3xl font-bold text-white mb-4">Kenapa Memilih Layanan Kami?</h2>
            <p class="text-blue-100 text-lg">Sistem pengaduan online yang aman, cepat, dan terpercaya</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h3 class="text-xl font-semibold mb-3">Aman & Terpercaya</h3>
                <p class="text-gray-600">Data Anda akan dijaga kerahasiaannya dengan sistem keamanan terbaik</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                <h3 class="text-xl font-semibold mb-3">Respon Cepat</h3>
                <p class="text-gray-600">Pengaduan Anda akan segera ditindaklanjuti oleh tim yang berpengalaman</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                <h3 class="text-xl font-semibold mb-3">Mudah Digunakan</h3>
                <p class="text-gray-600">Interface yang user-friendly dan dapat diakses dari berbagai perangkat</p>
            </div>
        </div>
        
        <div class="text-center mt-12" style="position: relative; z-index: 1;">
            <h3 class="text-2xl font-semibold text-white mb-6">Kategori Pengaduan</h3>
            <div class="flex flex-wrap justify-center gap-4">
                <span class="bg-red-600 bg-opacity-90 text-white px-4 py-2 rounded-full text-sm font-medium backdrop-blur">Kriminal</span>
                <span class="bg-blue-600 bg-opacity-90 text-white px-4 py-2 rounded-full text-sm font-medium backdrop-blur">Lalu Lintas</span>
                <span class="bg-yellow-600 bg-opacity-90 text-white px-4 py-2 rounded-full text-sm font-medium backdrop-blur">Korupsi</span>
                <span class="bg-purple-600 bg-opacity-90 text-white px-4 py-2 rounded-full text-sm font-medium backdrop-blur">Terorisme</span>
                <span class="bg-green-600 bg-opacity-90 text-white px-4 py-2 rounded-full text-sm font-medium backdrop-blur">Cyber Crime</span>
                <span class="bg-gray-600 bg-opacity-90 text-white px-4 py-2 rounded-full text-sm font-medium backdrop-blur">Lainnya</span>
            </div>
        </div>
    </div>
</div>
@endsection
