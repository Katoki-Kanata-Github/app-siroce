<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->q;

        // Kalau belum ketik apa-apa → tampilkan halaman kosong / trending
        if (!$query || strlen(trim($query)) < 2) {
            return view('search.results', [
                'query' => '',
                'documents' => collect(),
                'total' => 0,
                'time' => 0
            ]);
        }

        $start = microtime(true);

        $documents = Document::with(['folder.rak.category', 'uploader'])
            ->where('uraian', 'LIKE', "%{$query}%")
            ->orWhere('kode_klasifikasi', 'LIKE', "%{$query}%")
            ->orWhere('no_item', 'LIKE', "%{$query}%")
            ->orWhere('file_name', 'LIKE', "%{$query}%")
            ->orWhereHas('uploader', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('folder.rak.category', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('folder.rak', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('folder', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->latest()
            ->take(50)
            ->get();

        $time = round((microtime(true) - $start) * 1000, 2); // ms

        return view('search.results', compact('query', 'documents', 'time'));
    }
}
