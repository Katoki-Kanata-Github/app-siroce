<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;

class FolderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'rak_id' => 'required|exists:raks,id',
            'name'   => 'required|string|max:20',
        ]);

        Folder::create($request->all());

        return back()->with('success', 'Folder berhasil ditambahkan!');
    }

    public function update(Request $request, Folder $folder)
    {
        $request->validate(['name' => 'required|string|max:20']);
        $folder->update($request->only('name'));
        return back()->with('success', 'Folder berhasil diupdate!');
    }

    public function destroy(Folder $folder)
    {
        $folder->documents()->delete(); // hapus dokumen dulu
        $folder->delete();
        return back()->with('success', 'Folder berhasil dihapus!');
    }
}
