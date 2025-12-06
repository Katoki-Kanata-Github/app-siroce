<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Verifikasi;
use Illuminate\Http\Request;

class WorkListController extends Controller
{
    public function index()
    {
        $pengajuans = Pengajuan::with('user')->latest()->get();
        return view('worklist.index', compact('pengajuans'));
    }

    public function verifikasi(Pengajuan $pengajuan)
    {
        $checklist = [ // 18 item dari Excel kamu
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

        $verifikasi = Verifikasi::where('pengajuan_id', $pengajuan->id)->first() ?? new Verifikasi(['checklist' => array_fill_keys($checklist, ['lengkap' => false, 'keterangan' => ''])]);

        return view('worklist.verifikasi', compact('pengajuan', 'verifikasi', 'checklist'));
    }

    public function storeVerifikasi(Request $request, Pengajuan $pengajuan)
    {
        $request->validate([
            'checklist.*.lengkap' => 'boolean',
            'checklist.*.keterangan' => 'string|nullable',
        ]);

        $verifikasi = Verifikasi::updateOrCreate(
            ['pengajuan_id' => $pengajuan->id],
            [
                'keuangan_id' => auth()->id(),
                'checklist' => $request->checklist,
            ]
        );

        $allLengkap = true;
        foreach ($request->checklist as $item) {
            if (!$item['lengkap']) {
                $allLengkap = false;
                break;
            }
        }

        $pengajuan->update([
            'status' => $allLengkap ? 'approved' : 'rejected',
            'keterangan' => $allLengkap ? 'Verifikasi Lengkap' : 'Verifikasi Tidak Lengkap'
        ]);

        return redirect()->route('worklist.index')->with('success', 'Verifikasi berhasil!');
    }
}
