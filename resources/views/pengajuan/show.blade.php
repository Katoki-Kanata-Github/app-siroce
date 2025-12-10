{{-- resources/views/pengajuan/show.blade.php --}}
@extends('layouts.app')
@section('header', 'Cek Kelengkapan Dokumen')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-gray-100 py-8 px-6">
    <div class="max-w-7xl mx-auto">

        <!-- HEADER PENGAJUAN -->
        <div class="bg-white rounded-3xl shadow-2xl p-6 mb-6 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">
                        {{ $pengajuan->nama_kegiatan }}
                    </h1>
                    <div class="flex items-center gap-6 mt-4 text-sm">
                        <span class="text-gray-600">Divisi: <strong class="text-indigo-700">{{ Str::title(str_replace('_', ' ', $pengajuan->divisi)) }}</strong></span>
                        <span class="text-gray-600">Status: 
                            <span class="px-4 py-2 rounded-full font-reguler text-sm
                                @if($pengajuan->status === 'pending') bg-amber-100 text-amber-800
                                @elseif($pengajuan->status === 'approved') bg-emerald-100 text-emerald-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($pengajuan->status) }}
                            </span>
                        </span>
                    </div>
                </div>
                <div class = 'flex items-center gap-2 mt-6'>
                    @if($pengajuan->file_pdf)
                        <a href="{{ asset('storage/' . $pengajuan->file_pdf) }}" target="_blank"
                           class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-lg shadow-lg hover:scale-110 transition">
                            <i class="fas fa-file-pdf text-xl"></i>
                        </a>
                    @endif

                    @if($pengajuan->status === 'pending' && (auth()->id() === $pengajuan->user_id || auth()->user()->role === 'admin'))
                        <div>
                            <a href="{{ route('pengajuan.edit', $pengajuan) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg shadow-lg hover:scale-110 transition">
                                <i class="fas fa-edit text-xl"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>        

        <!-- TABEL CEKLIST — PERSIS EXCEL KAMU -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-300">
            <div class="bg-gradient-to-r from-teal-600 to-cyan-700 text-white p-6">
                <h2 class="text-lg font-bold text-center">
                    <i class="fas fa-clipboard-list mr-4"></i>
                    CEK LIST KELENGKAPAN DOKUMEN
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-100 to-gray-200 border-b-2 border-gray-400">
                        <tr>
                            <th class="px-6 py-5 font-bold text-gray-800 text-center bg-gradient-to-r from-green-100 to-green-200">NO</th>
                            <th class="px-6 py-5 font-bold text-gray-800 text-center bg-gradient-to-r from-green-100 to-green-200">Nama Dokumen dan TTD</th>
                            <th colspan="2" class="px-6 py-5 font-bold text-gray-800 text-center bg-gradient-to-r from-green-100 to-green-200">Dokumen</th>
                            <th colspan="2" class="px-6 py-5 font-bold text-gray-800 text-center bg-gradient-to-r from-green-100 to-green-200">Tanda Tangan</th>
                            <th class="px-6 py-5 font-bold text-gray-800 text-center bg-gradient-to-r from-green-100 to-green-200">Keterangan</th>
                        </tr>
                        <tr class="bg-gray-50">
                            <th colspan="2"></th>
                            <th class="px-6 py-3 text-center text-sm font-bold text-gray-700 bg-gradient-to-r from-green-100 to-green-200">Ada</th>
                            <th class="px-6 py-3 text-center text-sm font-bold text-gray-700 bg-gradient-to-r from-green-100 to-green-200">Tidak Ada</th>
                            <th class="px-6 py-3 text-center text-sm font-bold text-gray-700 bg-gradient-to-r from-green-100 to-green-200">Lengkap</th>
                            <th class="px-6 py-3 text-center text-sm font-bold text-gray-700 bg-gradient-to-r from-green-100 to-green-200">Belum</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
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

                    <tbody class="divide-y divide-gray-200">
                        @foreach($checklist as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-5 font-medium text-gray-800 w-20">
                                    {{ $item['no'] }}
                                </td>
                                <td class="px-6 py-5 text-gray-700 font-medium">
                                    {{ $item['nama'] }}
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <i class="fas fa-square text-2xl text-gray-300"></i>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <i class="fas fa-square text-2xl text-gray-300"></i>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <i class="fas fa-square text-2xl text-gray-300"></i>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <i class="fas fa-square text-2xl text-gray-300"></i>
                                </td>
                                <td class="px-6 py-5 text-sm text-gray-500 italic">
                                    {{ $item['no'] ? 'Wajib dilengkapi' : 'Periksa dengan teliti' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- FOOTER TABEL -->
            <div class="bg-gradient-to-r from-teal-600 to-cyan-700 text-white p-6 text-center">
                <p class="text-xl font-bold">
                    Pastikan semua dokumen lengkap sebelum diverifikasi Keuangan!
                </p>
                <p class="text-sm mt-2 opacity-90">
                    Jika ada yang kurang → klik tombol <strong>EDIT PENGAJUAN</strong> di atas
                </p>
            </div>
        </div>
    </div>
</div>
@endsection