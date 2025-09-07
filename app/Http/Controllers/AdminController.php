<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $totalPengaduan = Pengaduan::count();
        $pendingPengaduan = Pengaduan::where('status', 'menunggu')->count();
        $processedPengaduan = Pengaduan::where('status', 'diproses')->count();
        $completedPengaduan = Pengaduan::where('status', 'selesai')->count();
        
        $pengaduans = Pengaduan::latest()->limit(5)->get();
        
        return view('admin.dashboard', compact(
            'totalPengaduan',
            'pendingPengaduan',
            'processedPengaduan',
            'completedPengaduan',
            'pengaduans'
        ));
    }

    /**
     * Show all laporan (pengaduan list)
     *
     * @return \Illuminate\View\View
     */
    public function laporan()
    {
        $pengaduans = Pengaduan::latest()->paginate(15);
        
        return view('admin.laporan', compact('pengaduans'));
    }

    /**
     * Display the specified pengaduan.
     *
     * @param  \App\Models\Pengaduan  $pengaduan
     * @return \Illuminate\View\View
     */
    public function show(Pengaduan $pengaduan)
    {
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    /**
     * Update the specified pengaduan in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pengaduan  $pengaduan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
            'catatan_tindak_lanjut' => 'nullable|string',
        ]);

        $pengaduan->status = $request->status;
        $pengaduan->catatan_tindak_lanjut = $request->catatan_tindak_lanjut;
        $pengaduan->save();

        return redirect()->route('admin.pengaduan.show', $pengaduan->id)
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    /**
     * Remove the specified pengaduan from storage.
     *
     * @param  \App\Models\Pengaduan  $pengaduan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Pengaduan $pengaduan)
    {
        // Delete file if exists
        if ($pengaduan->foto_video && \Storage::disk('public')->exists($pengaduan->foto_video)) {
            \Storage::disk('public')->delete($pengaduan->foto_video);
        }

        $pengaduan->delete();

        return redirect()->route('admin.laporan')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }
}
