<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuans = Pengajuan::where('user_id', auth()->id())->latest()->get();
        return view('pengajuan.index', compact('pengajuans'));
    }

    public function create()
    {
        return view('pengajuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_berkas' => 'required|string|max:255',
            'file_pdf' => 'required|mimes:pdf|max:20480',
        ]);

        $path = $request->file('file_pdf')->store('pengajuan', 'public');

        Pengajuan::create([
            'user_id' => auth()->id(),
            'divisi' => auth()->user()->role,
            'nama_berkas' => $request->nama_berkas,
            'file_pdf' => $path,
        ]);

        return redirect()->route('pengajuan.index')->with('success', 'Pengajuan berhasil dikirim!');
    }
}
