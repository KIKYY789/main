<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    /**
     * Show the form for creating a new pengaduan.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('pengaduan.create');
    }

    /**
     * Store a newly created pengaduan in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nomor_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'foto_video' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $pengaduan = new Pengaduan();
        $pengaduan->nama = $validated['nama'];
        $pengaduan->email = $validated['email'];
        $pengaduan->nomor_hp = $validated['nomor_hp'];
        $pengaduan->alamat = $validated['alamat'];
        $pengaduan->kategori = $validated['kategori'];
        $pengaduan->deskripsi = $validated['deskripsi'];
        $pengaduan->status = 'menunggu';

        if ($request->hasFile('foto_video')) {
            $file = $request->file('foto_video');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('bukti', $filename, 'public');
            $pengaduan->foto_video = $path;
        }

        $pengaduan->save();

        return redirect()->route('pengaduan.create')
            ->with('success', 'Pengaduan Anda telah berhasil dikirim. Terima kasih!');
    }
}
