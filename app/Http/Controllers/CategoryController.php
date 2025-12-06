<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\Rak;
use App\Models\Folder;
use App\Models\Document;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): View
    {
        // Kalau kategori punya sub kategori (hanya UP Bendahara)
        if ($category->has_sub_category) {
            $subCategories = $category->subCategories()->orderBy('name')->get();
            return view('categories.up-bendahara', compact('category', 'subCategories'));
        }

        // Kalau tidak (PNBP, SPM, Laporan Keuangan) → langsung ke rak
        $raks = $category->raks()->orderByDesc('year')->orderBy('name')->get();
        return view('categories.with-rak', compact('category', 'raks'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $category->update($request->only('name'));
        return redirect()->route('categories.up-bendahara')->with('success', 'Kategori berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }

    // Halaman daftar Rak berdasarkan Sub Kategori (KKP/RM/TUP)
    public function upBendahara()
    {
        // Ambil subkategori berdasarkan slug kategori utama
        $subcategories = \App\Models\Subcategory::where('category_slug', 'up-bendahara')
            ->orderBy('name')
            ->get();

        // Jika tidak ada, tetap kirim array kosong (bukan null atau false!)
        return view('categories.up-bendahara', compact('subcategories'));
    }

    public function subCategory(SubCategory $subCategory): View
    {
        $raks = $subCategory->raks()->orderByDesc('year')->orderBy('name')->get();
        return view('categories.with-rak', compact('subCategory', 'raks'));
    }

    // Halaman daftar Folder dalam Rak
    public function rak(Rak $rak): View
    {
        $folders = $rak->folders()->orderBy('name')->get();
        return view('raks.show', compact('rak', 'folders'));
    }

    // Halaman daftar Dokumen dalam Folder
    public function folder(Folder $folder): View
    {
        $documents = $folder->documents()->latest()->get();
        return view('folders.show', compact('folder', 'documents'));
    }
}
