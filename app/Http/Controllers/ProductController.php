<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products = Product::all();
        confirmDelete('Hapus produk ini?');
        return view('product.index', compact('products'));
    }
    public function store(Request $request) {
  
        $id = $request->id;
        
        $request->validate([
            'nama_produk' => 'required|unique:products,nama_produk,' . $id,
            'harga_jual' => 'required|numeric|min:0',
            'harga_beli_pokok' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
         
        ],[
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.unique' => 'Nama produk sudah digunakan.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.numeric' => 'Harga jual harus berupa angka.',
            'harga_jual.min' => 'Harga jual tidak boleh kurang dari 0.',
            'harga_beli_pokok.required' => 'Harga beli wajib diisi.',
            'harga_beli_pokok.numeric' => 'Harga beli harus berupa angka.',
            'harga_beli.min' => 'Harga beli tidak boleh kurang dari 0.',
            'kategori_id.required' => 'Kategori harus dipilih.',
            'kategori_id.exists' => 'Kategori tidak valid.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.numeric' => 'Stok harus berupa angka.',
           
        ]);
        $newRequest = [
                'id' => $id,
                'nama_produk' => $request->nama_produk,
                'harga_jual' => $request->harga_jual,
                'harga_beli_pokok' => $request->harga_beli_pokok,
                'kategori_id' => $request->kategori_id,
                'stok' => $request->stok,
                'stok_minimum' => $request->stok_minimum,
                'is_active' => $request->is_active ? true : false,
            ];
            if (!$id) {
                $newRequest['sku'] = Product::generateSKU();
            }

        Product::updateOrCreate(
            ['id' => $id],
            $newRequest);
        

        toast()->success('Data produk berhasil disimpan.');
        return redirect()->route('master-data.product.index');
    }
    public function destroy(String $id) {
        $product = Product::findOrFail($id);
        $product->delete();

        toast()->success('Data produk berhasil dihapus.');
        return redirect()->route('master-data.product.index');
    }
}
