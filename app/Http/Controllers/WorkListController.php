<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkListController extends Controller
{
    // DAFTAR PENGAJUAN UNTUK KEUANGAN
    public function index()
    {
        // Hanya role keuangan yang boleh akses
        if (auth()->user()->role !== 'keuangan') {
            abort(403);
        }

        $pengajuan = Pengajuan::with('user')
            ->latest()
            ->get();

        return view('worklist.index', compact('pengajuan'));
    }

    // FORM VERIFIKASI 18 ITEM
    public function verifikasi(Pengajuan $pengajuan)
    {
        if (auth()->user()->role !== 'keuangan') {
            abort(403);
        }

        $checklist = [
            'Routing Slip',
            'Surat Tugas',
            'Pembebanan',
            'RAB',
            'Rincian Kuitansi',
            'SPBy',
            'Kuitansi Pembebanan',
            'Rencana Kebutuhan Dana',
            'Bukti Potong Pajak',
            'Surat Permohonan Kegiatan',
            'Disposisi Kepala Stasiun',
            'Lembaran SPPD',
            'Laporan Perjalanan Dinas',
            'Laporan Kegiatan Tugas',
            'Foto Kegiatan',
            'Bukti Kuitansi BBM',
            'Bukti Transportasi Udara',
            'Bukti Pembayaran Hotel',
        ];

        // Ambil data verifikasi kalau sudah pernah diverifikasi
        $verifikasi = Verifikasi::firstOrNew(['pengajuan_id' => $pengajuan->id]);

        return view('worklist.verifikasi', compact('pengajuan', 'verifikasi', 'checklist'));
    }

    // SIMPAN HASIL VERIFIKASI
    public function storeVerifikasi(Request $request, Pengajuan $pengajuan)
    {
        if (auth()->user()->role !== 'keuangan') {
            abort(403);
        }

        $request->validate([
            'checklist.*.dokumen' => 'required|in:ada,tidak',
            'checklist.*.ttd'     => 'required|in:lengkap,belum',
            'checklist.*.keterangan' => 'nullable|string|max:255',
        ]);

        // Simpan semua checklist
        $checklistData = [];
        foreach ($request->checklist as $index => $item) {
            $checklistData[$index] = [
                'dokumen' => $item['dokumen'],
                'ttd' => $item['ttd'],
                'keterangan' => $item['keterangan'] ?? '',
            ];
        }

        Verifikasi::updateOrCreate(
            ['pengajuan_id' => $pengajuan->id],
            [
                'keuangan_id' => auth()->id(),
                'checklist' => $checklistData,
            ]
        );

        // CEK APAKAH SEMUA LENGKAP?
        $semuaLengkap = true;
        foreach ($checklistData as $item) {
            if ($item['dokumen'] !== 'ada' || $item['ttd'] !== 'lengkap') {
                $semuaLengkap = false;
                break;
            }
        }

        // UPDATE STATUS PENGAJUAN
        $pengajuan->update([
            'status' => $semuaLengkap ? 'approved' : 'rejected',
            'keterangan' => $semuaLengkap
                ? 'Dokumen lengkap & tanda tangan sah — Disetujui'
                : 'Ada dokumen/tanda tangan yang kurang — Ditolak',
        ]);

        return redirect()->route('worklist.index')
            ->with('success', 'Verifikasi berhasil disimpan! Status pengajuan diperbarui.');
    }
}
