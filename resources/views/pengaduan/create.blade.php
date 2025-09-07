@extends('layouts.app')

@section('title', 'Form Pengaduan - Polda Jateng')

@section('content')
<style>
    /* Main Container */
    .pengaduan-container {
        background: linear-gradient(135deg, #1a365d 0%, #2d5a87 50%, #8B5A3C 100%);
        min-height: calc(100vh - 70px);
        margin-top: 70px;
        position: relative;
        overflow: hidden;
        padding: 2rem 0;
    }
    
    .pengaduan-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        background-size: 50px 50px;
    }
    
    .form-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }
    
    .form-header {
        background: linear-gradient(135deg, #8B5A3C, #A0522D);
        color: white;
        padding: 2rem;
        text-align: center;
        position: relative;
    }
    
    .form-header::before {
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
    
    .police-report-badge {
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
    
    .police-report-badge i {
        font-size: 2.5rem;
        color: #8B5A3C;
    }
    
    .form-title {
        font-size: 1.8rem;
        font-weight: bold;
        margin: 0;
        position: relative;
        z-index: 2;
    }
    
    .form-subtitle {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-top: 0.5rem;
        position: relative;
        z-index: 2;
    }
    
    .form-input {
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 1rem;
        background: #f9fafb;
        width: 100%;
    }
    
    .form-input:focus {
        border-color: #8B5A3C;
        background: white;
        box-shadow: 0 0 0 3px rgba(139, 90, 60, 0.1);
        outline: none;
    }
    
    .form-input.error {
        border-color: #ef4444;
    }
    
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        font-size: 0.9rem;
    }
    
    .form-label i {
        margin-right: 0.5rem;
        color: #8B5A3C;
    }
    
    .submit-btn {
        background: linear-gradient(135deg, #8B5A3C, #A0522D);
        color: white;
        padding: 1rem 2rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        width: 100%;
        font-size: 1.1rem;
        cursor: pointer;
    }
    
    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(139, 90, 60, 0.3);
    }
    
    .submit-btn:active {
        transform: translateY(0);
    }
    
    .success-alert {
        background: linear-gradient(45deg, #10b981, #059669);
        color: white;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
    }
    
    .success-alert i {
        margin-right: 0.5rem;
        font-size: 1.2rem;
    }
    
    .police-info-box {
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

<div class="pengaduan-container">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="form-container">
            <!-- Header -->
            <div class="form-header">
                <div class="police-report-badge">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h1 class="form-title">LAPORAN PENGADUAN</h1>
                <p class="form-subtitle">Sampaikan laporan Anda dengan detail yang jelas dan lengkap</p>
            </div>
            
            <!-- Form Content -->
            <div class="p-8">
                @if(session('success'))
                    <div class="success-alert">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Row 1: Data Pribadi -->
                    <div class="grid md:grid-cols-2 gap-4 mb-4">
                        <!-- Nama Lengkap -->
                        <div>
                            <label for="nama" class="form-label">
                                <i class="fas fa-user"></i>Nama Lengkap
                            </label>
                            <input type="text" 
                                   class="form-input w-full @error('nama') error @enderror" 
                                   id="nama" 
                                   name="nama" 
                                   value="{{ old('nama') }}" 
                                   placeholder="Masukkan nama lengkap" 
                                   required>
                            @error('nama')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope"></i>Email
                            </label>
                            <input type="email" 
                                   class="form-input w-full @error('email') error @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="contoh@email.com" 
                                   required>
                            @error('email')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Row 2: Kontak -->
                    <div class="grid md:grid-cols-2 gap-4 mb-4">
                        <!-- Nomor Telepon -->
                        <div>
                            <label for="telepon" class="form-label">
                                <i class="fas fa-phone"></i>Nomor Telepon
                            </label>
                            <input type="text" 
                                   class="form-input w-full @error('nomor_hp') error @enderror" 
                                   id="nomor_hp" 
                                   name="nomor_hp" 
                                   value="{{ old('nomor_hp') }}" 
                                   placeholder="08xxxxxxxxxx" 
                                   required>
                            @error('nomor_hp')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label for="kategori" class="form-label">
                                <i class="fas fa-tags"></i>Kategori Pengaduan
                            </label>
                            <select class="form-input w-full @error('kategori') error @enderror" 
                                    id="kategori" 
                                    name="kategori" 
                                    required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Kriminal" {{ old('kategori') == 'Kriminal' ? 'selected' : '' }}>Kriminal</option>
                                <option value="Lalu Lintas" {{ old('kategori') == 'Lalu Lintas' ? 'selected' : '' }}>Lalu Lintas</option>
                                <option value="Korupsi" {{ old('kategori') == 'Korupsi' ? 'selected' : '' }}>Korupsi</option>
                                <option value="Terorisme" {{ old('kategori') == 'Terorisme' ? 'selected' : '' }}>Terorisme</option>
                                <option value="Cyber Crime" {{ old('kategori') == 'Cyber Crime' ? 'selected' : '' }}>Cyber Crime</option>
                                <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('kategori')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Alamat Lengkap -->
                    <div>
                        <label for="alamat" class="form-label">
                            <i class="fas fa-map-marker-alt"></i>Alamat Lengkap
                        </label>
                        <input type="text" 
                               class="form-input w-full @error('alamat') error @enderror" 
                               id="alamat" 
                               name="alamat" 
                               value="{{ old('alamat') }}" 
                               placeholder="Alamat lengkap tempat tinggal" 
                               required>
                        @error('alamat')
                            <div class="text-red-500 text-sm mt-1 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Isi Pengaduan -->
                    <div>
                        <label for="isi" class="form-label">
                            <i class="fas fa-file-text"></i>Detail Pengaduan
                        </label>
                        <textarea class="form-input w-full @error('isi') error @enderror" 
                                  id="isi" 
                                  name="deskripsi" 
                                  rows="5" 
                                  placeholder="Jelaskan detail kejadian, waktu, tempat, dan kronologi secara lengkap..." 
                                  required>{{ old('isi') }}</textarea>
                        @error('isi')
                            <div class="text-red-500 text-sm mt-1 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>



                    <!-- Bukti -->
                    <div>
                        <label for="bukti" class="form-label">
                            <i class="fas fa-paperclip"></i>Bukti Pendukung (Opsional)
                        </label>
                        <input type="file" 
                               class="form-input w-full @error('bukti') error @enderror" 
                               id="bukti" 
                               name="foto_video" 
                               accept=".jpg,.jpeg,.png,.pdf">
                        <div class="text-sm text-gray-500 mt-2 flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            Format yang didukung: JPG, PNG, PDF. Maksimal 2MB
                        </div>
                        @error('bukti')
                            <div class="text-red-500 text-sm mt-1 flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Pengaduan
                        </button>
                    </div>

                    <!-- Police Info -->
                    <div class="police-info-box">
                        <i class="fas fa-shield-alt mr-2"></i>
                        <strong>JAMINAN KEAMANAN:</strong> Data Anda akan dijaga kerahasiaannya. Setiap pengaduan akan ditindaklanjuti sesuai prosedur kepolisian yang berlaku.
                    </div>
                </form>
            </div>
        </div>
        </div>
    </div>
</div>
@endsection
