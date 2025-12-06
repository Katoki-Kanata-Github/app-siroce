<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'folder_id' => 'required|exists:folders,id',
            'title'     => 'required|string|max:255',
            'file'      => 'required|mimes:pdf|max:20480', // max 20MB
            // metadata lain boleh nullable
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('documents', $fileName, 'public');

            Document::create([
                'folder_id'           => $request->folder_id,
                'title'               => $request->title,
                'description'         => $request->description,
                'file_path'           => $path,
                'file_name'           => $file->getClientOriginalName(),
                'file_size'           => $file->getSize(),
                'uploaded_by'         => auth()->id(),
                'kode_klasifikasi'    => $request->kode_klasifikasi,
                'indeks1'             => $request->indeks1,
                'indeks2'             => $request->indeks2,
                'no_item'             => $request->no_item,
                'uraian'              => $request->uraian,
                'realisasi_anggaran'  => $request->realisasi_anggaran,
                'tanggal_terima'      => $request->tanggal_terima,
                'tingkat_pertimbangan' => $request->tingkat_pertimbangan,
                'jumlah_halaman'      => $request->jumlah_halaman,
                'nomor_spm'           => $request->nomor_spm,
                'nomor_sp2d'          => $request->nomor_sp2d,
                'nilai_sp2d'          => $request->nilai_sp2d,
                'unit_pengolah_arsip' => $request->unit_pengolah_arsip,
                'retensi_aktif'       => $request->retensi_aktif,
                'retensi_inaktif'     => $request->retensi_inaktif,
                'nasib_akhir_arsip'   => $request->nasib_akhir_arsip,
                'klasifikasi_keamanan' => $request->klasifikasi_keamanan,
                'status'              => $request->status,
                'jenis_rak'           => $request->jenis_rak,
                'keterangan'          => $request->keterangan,
            ]);
        }

        return back()->with('success', 'Dokumen berhasil diupload!');
    }

    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();
        return back()->with('success', 'Dokumen dihapus!');
    }

    public function create(Folder $folder)
    {
        // Cuma staff & admin yang boleh upload
        if (!in_array(auth()->user()->role, ['admin', 'keuangan'])) {
            abort(403);
        }

        return view('documents.upload', compact('folder'));
    }

    public function download(Document $document)
    {
        if (!auth()->check()) {
            abort(403);
        }

        $filePath = storage_path('app/public/' . $document->file_path);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File tidak ditemukan!');
        }

        return response()->download(
            $filePath,
            $document->file_name ?? 'dokumen.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }

    public function edit(Document $document)
    {
        
        if (!in_array(auth()->user()->role, ['admin', 'keuangan'])) {
            abort(403);
        }

        return view('documents.edit', compact('document'));
    }

    
    public function update(Request $request, Document $document)
    {
        if (!in_array(auth()->user()->role, ['admin', 'keuangan'])) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'nullable|mimes:pdf|max:20480',
        ]);

        $data = $request->except('file');

        if ($request->hasFile('file')) {
            // Hapus file lama
            Storage::delete('public/' . $document->file_path);

            // Simpan file baru dengan nama asli
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $path = $file->storeAs('documents', $fileName, 'public');

            $data['file_path'] = $path;
            $data['file_name'] = $fileName;
        }

        $document->update($data);
        $document->save();

        return redirect()->route('folder.show', $document->folder_id)
            ->with('success', 'Dokumen berhasil diperbarui!');
    }

    public function show(Folder $folder)
    {
        // Eager load relasi uploader biar tidak N+1 query
        $documents = $folder->documents()
            ->with('uploader')
            ->orderBy('created_at', 'desc')
            ->get();

        // PASTIKAN KIRIM $folder DAN $documents
        return view('folders.show', compact('folder', 'documents'));
    }
}
