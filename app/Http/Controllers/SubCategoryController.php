<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubCategoryController extends Controller
{
    public function index(Category $category)
    {
        $subcategories = $category->subcategories()->orderBy('name')->get();
        return view('subcategories.index', compact('category', 'subcategories'));
    }

    public function create(Category $category)
    {
        return view('subcategories.create', compact('category'));
    }

    public function store(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:sub_categories,name,NULL,id,category_id,' . $category->id,
            'code' => 'nullable|string|max:20|unique:sub_categories,code,NULL,id,category_id,' . $category->id,
        ]);

        $category->subcategories()->create([
            'name' => $request->name,
            'code' => $request->code ?? Str::upper(Str::slug($request->name, '')),
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('categories.show', $category)
            ->with('success', 'Sub Kategori berhasil ditambahkan!');
    }

    public function edit(Category $category, SubCategory $subcategory)
    {
        // Pastikan subkategori milik category yang benar
        if ($subcategory->category_id !== $category->id) abort(404);

        return view('subcategories.edit', compact('category', 'subcategory'));
    }

    public function update(Request $request, Category $category, SubCategory $subcategory)
    {
        if ($subcategory->category_id !== $category->id) abort(404);

        $request->validate([
            'name' => 'required|string|max:100|unique:sub_categories,name,' . $subcategory->id . ',id,category_id,' . $category->id,
            'code' => 'nullable|string|max:20|unique:sub_categories,code,' . $subcategory->id . ',id,category_id,' . $category->id,
        ]);

        $subcategory->update([
            'name' => $request->name,
            'code' => $request->code ?? Str::upper(Str::slug($request->name, '')),
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('categories.show', $category)
            ->with('success', 'Sub Kategori berhasil diperbarui!');
    }

    public function destroy(Category $category, SubCategory $subcategory)
    {
        if ($subcategory->category_id !== $category->id) abort(404);

        // Cek apakah ada rak di dalamnya
        if ($subcategory->raks()->exists()) {
            return back()->with('error', 'Tidak bisa dihapus! Masih ada Rak di dalam Sub Kategori ini.');
        }

        $subcategory->delete();

        return back()->with('success', 'Sub Kategori berhasil dihapus!');
    }
}
