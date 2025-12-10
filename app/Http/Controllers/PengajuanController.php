<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuan = Pengajuan::where('user_id', auth()->id())->latest()->get();
        return view('pengajuan.index', compact('pengajuan'));
    }

    public function create()
    {
        $divisiOptions = [
            'program',
            'berita',
            'teknik',
            'kmb',
            'promo',
            'umum',
            'tata_usaha',
            'pengembangan_usaha',
            'keuangan',
            'admin'
        ];
        return view('pengajuan.create', compact('divisiOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'divisi' => 'required|in:program,berita,teknik,kmb,promo,umum,tata_usaha,pengembangan_usaha',
            'file_pdf' => 'required|mimes:pdf|max:20480',
        ]);

        $path = $request->file('file_pdf')->store('pengajuan', 'public');

        Pengajuan::create([
            'user_id'       => auth()->id(),
            'nama_kegiatan' => $request->nama_kegiatan,
            'divisi'        => $request->divisi,
            'file_pdf'      => $path,
            'status'        => 'pending',
        ]);

        return redirect()->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil dikirim ke Keuangan untuk diverifikasi!');
    }
    
    public function edit(Pengajuan $pengajuan)
    {
        if (auth()->id() !== $pengajuan->user_id && auth()->user()->role !== 'admin ') {
            abort(403);
        }

        if ($pengajuan->status !== 'pending'){
            return back()->with('error', 'Pengajuan sudah diverifikasi, tidak bisa di edit!');
        }

        return view('pengajuan.edit', compact('pengajuan'));
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        if (auth()->id() !== $pengajuan->user_id && auth()->user()->role !== 'admin ') {
            abort(403);
        }
        if ($pengajuan->status !== 'pending') {
            return back()->with('error', 'Pengajuan sudah diverifikasi!');
        }
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'file_pdf' => 'nullable|mimes:pdf|max:20480',
        ]);

        $data = $request->only('nama_kegiatan');

        if ($request->hasFile('file_pdf')) {
            Storage::delete('public/' . $pengajuan->file_pdf);
            $data['file_pdf'] = $request->file('file_pdf')->store('pengajuan', 'public');
        }

        $pengajuan->update($data);

        return redirect()->route('pengajuan.index')->with('success', 'Pengajuan berhasil diperbarui!');
    }

    public function destroy (Pengajuan $pengajuan)
    {
        if (auth()->id() !== $pengajuan->user_id && auth()->user()->role !== 'admin ') {
            abort(403);
        }

        if ($pengajuan->status !== 'pending') {
            return back()->with('error', 'Pengajuan sudah diverifikasi, tidak bisa dihapus!');
        }

        if ($pengajuan->file_pdf) {
            Storage::delete('public/' . $pengajuan->file_pdf);
        }

        $pengajuan->delete();
        return back()->with('success', 'Pengajuan berhasil dihapus');
    }

    public function show(Pengajuan $pengajuan)
    {
        if (auth()->id() !== $pengajuan->user_id && auth()->user()->role !== 'admin' && auth()->user()->role !== 'keuangan') {
            abort(403);
        }

        return view('pengajuan.show', compact('pengajuan'));
    }
}
