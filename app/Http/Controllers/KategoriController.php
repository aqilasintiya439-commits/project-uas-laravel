<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\support\Str;


class KategoriController extends Controller
{
    public function index() 
    {
        $kategori = Kategori::all();
        confirmDelete('Hapus data', 'Apakah anda yakin menghapus data kategori ini?', );
        return view('kategori.index', compact('kategori'));
    }
    public function store(Request $request) {
        $id = $request->id;
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori,'.$id,
            'deskripsi' => 'required|max:100|min:8'
        ],[
            'nama_kategori.required' => 'Nama Kategori wajib diisi',
            'nama_kategori.unique' => 'Nama Kategori sudah ada',
            'deskripsi.required' => 'Deskripsi wajib diisi',
            'deskripsi.max' => 'Deskripsi maksimal 100 karakter',
            'deskripsi.min' => 'Deskripsi minimal 8 karakter',
        ]);
       Kategori::updateOrCreate(
        ['id' => $id],
        [
            'nama_kategori' => $request->nama_kategori,
            'slug' => \Str::slug($request->nama_kategori), 
            'deskripsi' => $request->deskripsi,
        ]
       );
       toast()->success('Data kategori berhasil disimpan');
         return redirect()->route('master-data.kategori.index');
    }
    public function destroy(String $id) {
       $kategori = Kategori::findOrFail($id);
         $kategori->delete();
            toast()->success('Data kategori berhasil dihapus');
            return redirect()->route('master-data.kategori.index');
    }
}
