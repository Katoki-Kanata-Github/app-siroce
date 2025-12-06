<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\View\View;
use App\Models\Document;
use App\Models\Folder;
use App\Models\Rak;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_kategori' => Category::count(),
            'total_rak'      => Rak::count(),
            'total_folder'   => Folder::count(),
            'total_dokumen'  => Document::count(),
            'dokumen_bulan_ini' => Document::whereMonth('created_at', now()->month)->count(),
            'belum_ada_pdf'  => Document::whereNull('file_path')->orWhere('file_path', '')->count(),
        ];

        $recent_docs = Document::with('folder.rak')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact('stats', 'recent_docs'));
    }
}
