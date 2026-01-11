<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable = [
        'sku',
        'nama_produk',
        'harga_jual',
        'harga_beli_pokok',
        'kategori_id',
        'stok',
        'stok_minimum',
        'is_active',
    ];

    public static function generateSKU()
    {
      $prefix = 'SKU-';
      $maxId = self::max('id');
      $sku = $prefix . str_pad($maxId + 1, 5, '0', STR_PAD_LEFT);
      return $sku;
    }
}
