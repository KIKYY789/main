@extends('layouts.admin')

@section('title', 'Detail Laporan - Admin Polda Jateng')

@section('content')
<style>
    .detail-container {
        background: linear-gradient(135deg, #1a365d 0%, #2d5a87 50%, #8B5A3C 100%);
        min-height: calc(100vh - 70px);
        padding: 2rem 0;
        position: relative;
        overflow: hidden;
    }
    
    .detail-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        background-size: 50px 50px;
    }
    
    .detail-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        overflow: hidden;
        position: relative;
        z-index: 1;
    }
    
    .detail-header {
        background: linear-gradient(135deg, #8B5A3C, #A0522D);
        color: white;
        padding: 2rem;
        position: relative;
    }
    
    .detail-header::before {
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
    
    .police-file-badge {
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
    
    .police-file-badge i {
        font-size: 2.5rem;
        color: #8B5A3C;
    }
    
    .detail-content {
        padding: 2rem;
    }
    
    .field-group {
        margin-bottom: 1.5rem;
        padding: 1rem;
        background: #f8fafc;
        border-radius: 10px;
        border-left: 4px solid #8B5A3C;
    }
    
    .field-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        font-size: 0.9rem;
    }
    
    .field-label i {
        margin-right: 0.5rem;
        color: #8B5A3C;
    }
    
    .field-value {
        color: #1f2937;
        font-size: 1rem;
        line-height: 1.6;
    }
    
    .status-form {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 10px;
        padding: 1.5rem;
        margin-top: 2rem;
    }
    
    .form-select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        background: white;
        transition: all 0.3s ease;
    }
    
    .form-select:focus {
        border-color: #8B5A3C;
        outline: none;
        box-shadow: 0 0 0 3px rgba(139, 90, 60, 0.1);
    }
    
    .form-textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        background: white;
        transition: all 0.3s ease;
        resize: vertical;
        min-height: 100px;
    }
    
    .form-textarea:focus {
        border-color: #8B5A3C;
        outline: none;
        box-shadow: 0 0 0 3px rgba(139, 90, 60, 0.1);
    }
    
    .update-btn {
        background: linear-gradient(135deg, #8B5A3C, #A0522D);
        color: white;
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .update-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(139, 90, 60, 0.3);
    }
    
    .back-btn {
        background: #6b7280;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
    }
    
    .back-btn:hover {
        background: #4b5563;
        transform: translateY(-2px);
        text-decoration: none;
        color: white;
    }
    
    .evidence-image {
        max-width: 300px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .evidence-image:hover {
        transform: scale(1.05);
    }
    
    .image-modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.9);
    }
    
    .modal-content {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
        max-height: 80%;
        object-fit: contain;
    }
    
    .modal-close {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #f1f1f1;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }
    
    .modal-close:hover {
        color: #bbb;
    }
    
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .status-menunggu { background: #fef3c7; color: #92400e; }
    .status-diproses { background: #e0e7ff; color: #3730a3; }
    .status-selesai { background: #d1fae5; color: #065f46; }
    .status-ditolak { background: #fee2e2; color: #991b1b; }
</style>

<div class="detail-container">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="detail-card">
            <!-- Header -->
            <div class="detail-header">
                <div class="police-file-badge">
                    <i class="fas fa-file-medical-alt"></i>
                </div>
                <h1 class="text-2xl font-bold text-center" style="position: relative; z-index: 2;">
                    BERKAS LAPORAN #{{ $pengaduan->id }}
                </h1>
                <p class="text-center text-blue-100 mt-2" style="position: relative; z-index: 2;">
                    {{ $pengaduan->kategori }} - {{ $pengaduan->created_at->format('d F Y, H:i') }}
                </p>
                
                <div class="flex justify-between items-center mt-4" style="position: relative; z-index: 2;">
                    <a href="{{ route('admin.laporan') }}" class="back-btn">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Laporan
                    </a>
                    <div class="flex items-center gap-3">
                        <span class="status-badge status-{{ $pengaduan->status }}">
                            {{ strtoupper($pengaduan->status) }}
                        </span>
                        <form action="{{ route('admin.pengaduan.destroy', $pengaduan->id) }}" 
                              method="POST" 
                              style="display: inline;"
                              onsubmit="return confirm('Yakin ingin menghapus pengaduan ini? Data akan dihapus permanen!')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm font-semibold transition-all">
                                <i class="fas fa-trash mr-2"></i>Hapus Pengaduan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="detail-content">
                <!-- Data Pelapor -->
                <div class="grid md:grid-cols-2 gap-4 mb-6">
                    <div class="field-group">
                        <div class="field-label">
                            <i class="fas fa-user"></i>Nama Pelapor
                        </div>
                        <div class="field-value">{{ $pengaduan->nama }}</div>
                    </div>
                    
                    <div class="field-group">
                        <div class="field-label">
                            <i class="fas fa-envelope"></i>Email
                        </div>
                        <div class="field-value">{{ $pengaduan->email }}</div>
                    </div>
                    
                    <div class="field-group">
                        <div class="field-label">
                            <i class="fas fa-phone"></i>Nomor Telepon
                        </div>
                        <div class="field-value">{{ $pengaduan->nomor_hp }}</div>
                    </div>
                    
                    <div class="field-group">
                        <div class="field-label">
                            <i class="fas fa-calendar"></i>Tanggal Laporan
                        </div>
                        <div class="field-value">{{ $pengaduan->created_at->format('d F Y') }}</div>
                    </div>
                </div>
                
                <!-- Detail Pengaduan -->
                <div class="field-group">
                    <div class="field-label">
                        <i class="fas fa-tags"></i>Kategori Laporan
                    </div>
                    <div class="field-value">{{ $pengaduan->kategori }}</div>
                </div>
                
                <div class="field-group">
                    <div class="field-label">
                        <i class="fas fa-map-marker-alt"></i>Alamat Pelapor
                    </div>
                    <div class="field-value">{{ $pengaduan->alamat }}</div>
                </div>
                
                <div class="field-group">
                    <div class="field-label">
                        <i class="fas fa-file-text"></i>Detail Laporan
                    </div>
                    <div class="field-value">{{ $pengaduan->deskripsi }}</div>
                </div>
                
                <!-- Bukti -->
                @if($pengaduan->foto_video)
                <div class="field-group">
                    <div class="field-label">
                        <i class="fas fa-paperclip"></i>Bukti Pendukung
                    </div>
                    <div class="field-value">
                        @php
                            $extension = strtolower(pathinfo($pengaduan->foto_video, PATHINFO_EXTENSION));
                        @endphp
                        
                        @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                            <div class="mb-3">
                                <img src="{{ Storage::url($pengaduan->foto_video) }}" alt="Bukti Pendukung" class="evidence-image" onclick="openImageModal(this.src)">
                                <p class="text-sm text-gray-500 mt-2">Klik gambar untuk memperbesar</p>
                            </div>
                            <a href="{{ Storage::url($pengaduan->foto_video) }}" target="_blank" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                <i class="fas fa-download mr-2"></i>Download Gambar
                            </a>
                        @else
                            <div class="p-4 bg-gray-100 rounded-lg border">
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-file text-gray-500 text-2xl mr-3"></i>
                                    <div>
                                        <p class="font-medium">{{ basename($pengaduan->foto_video) }}</p>
                                        <p class="text-sm text-gray-500">File {{ strtoupper($extension) }}</p>
                                    </div>
                                </div>
                                <a href="{{ Storage::url($pengaduan->foto_video) }}" target="_blank" class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                    <i class="fas fa-download mr-2"></i>Download File
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
                @endif
                
                <!-- Catatan Admin -->
                @if($pengaduan->catatan_tindak_lanjut)
                <div class="field-group">
                    <div class="field-label">
                        <i class="fas fa-sticky-note"></i>Catatan Petugas
                    </div>
                    <div class="field-value">{{ $pengaduan->catatan_tindak_lanjut }}</div>
                </div>
                @endif
                
                <!-- Form Update Status -->
                <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}" method="POST" class="status-form">
                    @csrf
                    @method('PUT')
                    
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fas fa-edit mr-2 text-blue-600"></i>Update Status Laporan
                    </h3>
                    
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label for="status" class="field-label">
                                <i class="fas fa-flag"></i>Status
                            </label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="menunggu" {{ $pengaduan->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ $pengaduan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="catatan_tindak_lanjut" class="field-label">
                                <i class="fas fa-comment"></i>Catatan Petugas
                            </label>
                            <textarea name="catatan_tindak_lanjut" id="catatan_tindak_lanjut" class="form-textarea" placeholder="Tambahkan catatan atau keterangan...">{{ $pengaduan->catatan_tindak_lanjut }}</textarea>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="update-btn">
                            <i class="fas fa-save mr-2"></i>Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="image-modal">
    <span class="modal-close" onclick="closeImageModal()">&times;</span>
    <img class="modal-content" id="modalImage">
</div>

<script>
function openImageModal(src) {
    document.getElementById('imageModal').style.display = 'block';
    document.getElementById('modalImage').src = src;
}

function closeImageModal() {
    document.getElementById('imageModal').style.display = 'none';
}

// Close modal when clicking outside the image
window.onclick = function(event) {
    var modal = document.getElementById('imageModal');
    if (event.target == modal) {
        closeImageModal();
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeImageModal();
    }
});
</script>
@endsection
