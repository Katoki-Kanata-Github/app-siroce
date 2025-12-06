<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Rak;
use Illuminate\Http\Request;

class RakController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'year' => 'required|integer|min:2000|max:2099',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
        ]);

        \App\Models\Rak::create($request->all());

        return back()->with('success', 'Rak berhasil ditambahkan!');
    }

    public function update(Request $request, Rak $rak) 
    {
        $request->validate(['name' => 'required', 'year' => 'required|integer']);
        $rak->update($request->only('name', 'year'));
        return back()->with('succes', 'Rak berhasil di ubah!');
    }

    public function destroy($id)
    {
        $rak = Rak::findOrFail($id);
        $rak->delete();
        return back()->with('success', 'Rak berhasil dihapus!');
    }
}
