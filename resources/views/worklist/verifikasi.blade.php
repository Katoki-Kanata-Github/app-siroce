@extends('layouts.app')
@section('header', 'Verifikasi: ' . $pengajuan->nama_kegiatan)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-gray-100 py-12 px-6">
    <div class="max-w-7xl mx-auto">

        <!-- KARTU UTAMA — SAMA PERSIS DENGAN pengajuan.show -->
        <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-white/50 hover:shadow-3xl transition-all duration-500">

            <!-- HEADER -->
            <div class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-reguler mb-2">
                            {{ $pengajuan->nama_kegiatan }}
                        </h1>
                        <div class="flex items-center gap-6 text-sm">
                            <span class="opacity-90">
                                <i class="fas fa-user mr-2"></i>
                                {{ $pengajuan->user->name }}
                            </span>
                            <span class="opacity-90">
                                <i class="fas fa-building mr-2"></i>
                                {{ Str::title(str_replace('_', ' ', $pengajuan->divisi)) }}
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        @if($pengajuan->file_pdf)
                            <a href="{{ asset('storage/' . $pengajuan->file_pdf) }}" target="_blank"
                               class="items-center gap-3 bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg font-medium text-sm backdrop-blur-sm transition">
                                <i class="fas fa-file-pdf"></i>
                                Lihat PDF
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- FORM VERIFIKASI -->
            <form method="POST" action="{{ route('worklist.storeVerifikasi', $pengajuan) }}">
                @csrf

                <div class="p-2">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gradient-to-r from-gray-100 to-gray-200">
                                    <th class="px-6 py-5 font-medium text-gray-800 text-center w-24">NO</th>
                                    <th class="px-6 py-5 font-medium text-gray-800">Nama Dokumen dan TTD</th>
                                    <th colspan="2" class="px-6 py-5 font-medium text-gray-800 text-center bg-gradient-to-r from-green-100 to-green-200">Dokumen</th>
                                    <th colspan="2" class="px-6 py-5 font-medium text-gray-800 text-center bg-gradient-to-r from-blue-100 to-blue-200">Tanda Tangan</th>
                                    <th class="px-6 py-5 font-medium text-gray-800 text-center">Keterangan</th>
                                </tr>
                                <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                                    <th colspan="2"></th>
                                    <th class="px-6 py-4 text-center font-medium text-green-700">Ada</th>
                                    <th class="px-6 py-4 text-center font-medium text-red-700">Tidak Ada</th>
                                    <th class="px-6 py-4 text-center font-medium text-green-700">Lengkap</th>
                                    <th class="px-6 py-4 text-center font-medium text-red-700">Belum</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-300 text-sm">
                                @php
                                    $checklist = [
                                        ['no' => 'I.1',  'nama' => 'Routing Slip'],
                                        ['no' => '2',    'nama' => 'Surat Tugas'],
                                        ['no' => '3',    'nama' => 'Pembebanan'],
                                        ['no' => '4',    'nama' => 'RAB'],
                                        ['no' => '5',    'nama' => 'Rincian Kuitansi'],
                                        ['no' => '6',    'nama' => 'SPBy'],
                                        ['no' => '7',    'nama' => 'Kuitansi Pembebanan'],
                                        ['no' => '8',    'nama' => 'Rencana Kebutuhan Dana'],
                                        ['no' => '9',    'nama' => 'Bukti Potong Pajak'],
                                        ['no' => '',     'nama' => 'Dokumen Pendukung'],
                                        ['no' => 'II.1', 'nama' => 'Surat Permohonan Kegiatan'],
                                        ['no' => '',     'nama' => '1.1 RAB'],
                                        ['no' => '',     'nama' => '1.2 KAK'],
                                        ['no' => '',     'nama' => 'Sinopsis (Produksi Prog dan Berita) / Treatment Produksi'],
                                        ['no' => '2',    'nama' => 'Disposisi Kepala Stasiun'],
                                        ['no' => '3',    'nama' => 'Lembaran SPPD'],
                                        ['no' => '4',    'nama' => 'Laporan Perjalanan Dinas'],
                                        ['no' => '5',    'nama' => 'Laporan Kegiatan Tugas'],
                                        ['no' => '6',    'nama' => 'Foto Kegiatan'],
                                        ['no' => '7',    'nama' => 'Bukti Kuitansi BBM'],
                                        ['no' => '8',    'nama' => 'Bukti Transportasi Udara'],
                                        ['no' => '9',    'nama' => 'Bukti Pembayaran Hotel'],
                                        ['no' => '10',   'nama' => 'Bukti Pembayaran Transportasi Darat'],
                                        ['no' => '11',   'nama' => 'Bukti Belanja Sewa'],
                                        ['no' => '12',   'nama' => 'Surat izin Permohonan Sewa'],
                                        ['no' => '13',   'nama' => 'Surat Persetujuan Sewa'],
                                        ['no' => '14',   'nama' => 'Berita Acara Pemakaian Sewa'],
                                        ['no' => '15',   'nama' => 'Foto Copy KTP/NPWP'],
                                        ['no' => '16',   'nama' => 'Surat Penunjukan Pengisi Acara'],
                                        ['no' => '17',   'nama' => 'Berita Acara Penyelesaian Pengisi Acara'],
                                        ['no' => '',     'nama' => 'Standar Dokumen Pengadaan B/J*)'],
                                    ];
                                @endphp

                                @foreach($checklist as $item)
                                    <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-gray-100 transition">
                                        <td class="px-6 py-5 font-reguler text-center text-gray-800">
                                            {{ $item['no'] }}
                                        </td>
                                        <td class="px-6 py-5 font-medium text-gray-700">
                                            {{ $item['nama'] }}
                                        </td>
                                        <!-- DOKUMEN: Ada / Tidak Ada -->
                                        <td class="px-6 py-5 text-center">
                                            <input type="radio" name="checklist[{{ $loop->index }}][dokumen]" value="ada" 
                                                   {{ ($verifikasi->checklist[$loop->index]['dokumen'] ?? '') === 'ada' ? 'checked' : '' }}
                                                   class="radio radio-success radio-lg">
                                        </td>
                                        <td class="px-6 py-5 text-center">
                                            <input type="radio" name="checklist[{{ $loop->index }}][dokumen]" value="tidak" 
                                                   {{ ($verifikasi->checklist[$loop->index]['dokumen'] ?? '') === 'tidak' ? 'checked' : '' }}
                                                   class="radio radio-error radio-lg">
                                        </td>
                                        <!-- TANDA TANGAN: Lengkap / Belum -->
                                        <td class="px-6 py-5 text-center">
                                            <input type="radio" name="checklist[{{ $loop->index }}][ttd]" value="lengkap" 
                                                   {{ ($verifikasi->checklist[$loop->index]['ttd'] ?? '') === 'lengkap' ? 'checked' : '' }}
                                                   class="radio radio-success radio-lg">
                                        </td>
                                        <td class="px-6 py-5 text-center">
                                            <input type="radio" name="checklist[{{ $loop->index }}][ttd]" value="belum" 
                                                   {{ ($verifikasi->checklist[$loop->index]['ttd'] ?? '') === 'belum' ? 'checked' : '' }}
                                                   class="radio radio-error radio-lg">
                                        </td>
                                        <td class="px-6 py-5">
                                            <input type="text" name="checklist[{{ $loop->index }}][keterangan]" 
                                                   value="{{ $verifikasi->checklist[$loop->index]['keterangan'] ?? '' }}" 
                                                   placeholder="Keterangan (opsional)" 
                                                   class="input input-bordered w-full text-sm">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- TOMBOL SIMPAN -->
                    <div class="text-center mt-12">
                        <button type="submit" 
                                class="bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white px-4 py-2 rounded-lg text-lg font-reguler shadow-2xl transform hover:scale-105 transition-all duration-500">
                            <i class="fas fa-save mr-6"></i>
                            Simpan Verifikasi & Update Status
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection