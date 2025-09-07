@extends('layouts.admin')

@section('title', 'Daftar Laporan - Admin Polda Jateng')

@section('content')
<style>
    .laporan-container {
        background: linear-gradient(135deg, #1a365d 0%, #2d5a87 50%, #8B5A3C 100%);
        min-height: calc(100vh - 70px);
        padding: 2rem 0;
        position: relative;
        overflow: hidden;
    }
    
    .laporan-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
        background-size: 50px 50px;
    }
    
    .laporan-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        position: relative;
        z-index: 1;
    }
    
    .laporan-table {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        position: relative;
        z-index: 1;
    }
    
    .table-header {
        background: linear-gradient(135deg, #8B5A3C, #A0522D);
        color: white;
        padding: 1.5rem;
    }
    
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .status-menunggu { background: #fef3c7; color: #92400e; }
    .status-diproses { background: #e0e7ff; color: #3730a3; }
    .status-selesai { background: #d1fae5; color: #065f46; }
    .status-ditolak { background: #fee2e2; color: #991b1b; }
</style>

<div class="laporan-container">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Header -->
        <div class="laporan-header">
            <div class="text-center">
                <h1 class="text-2xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-clipboard-list mr-3 text-amber-600"></i>Daftar Laporan Pengaduan
                </h1>
                <p class="text-gray-600">Seluruh laporan pengaduan dari masyarakat</p>
                
                @if(session('success'))
                    <div class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Laporan Table -->
        <div class="laporan-table">
            <div class="table-header">
                <h2 class="text-xl font-bold">
                    <i class="fas fa-list mr-3"></i>Semua Laporan Pengaduan
                </h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($pengaduans as $pengaduan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm font-medium text-gray-900">#{{ $pengaduan->id }}</td>
                            <td class="px-4 py-4 text-sm text-gray-900">{{ $pengaduan->nama }}</td>
                            <td class="px-4 py-4 text-sm text-gray-600">{{ $pengaduan->kategori }}</td>
                            <td class="px-4 py-4 text-sm text-gray-900">{{ Str::limit($pengaduan->deskripsi, 30) }}</td>
                            <td class="px-4 py-4">
                                <span class="status-badge status-{{ $pengaduan->status }}">
                                    {{ ucfirst($pengaduan->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-600">{{ $pengaduan->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-4 text-sm">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}" 
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs">
                                        <i class="fas fa-eye mr-1"></i>Detail
                                    </a>
                                    <form action="{{ route('admin.pengaduan.destroy', $pengaduan->id) }}" 
                                          method="POST" 
                                          style="display: inline;"
                                          onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
                                            <i class="fas fa-trash mr-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-4"></i>
                                <p>Belum ada laporan pengaduan masuk</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($pengaduans->hasPages())
            <div class="px-4 py-3 border-t">
                {{ $pengaduans->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection