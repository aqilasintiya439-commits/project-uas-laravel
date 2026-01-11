@extends('layouts.app')
@section('content_title', 'Data Produk')
@section('content')

<div class="card">
    <div class="p-2 d-flex justify-content-between border">
        <h4 class="h5">Data Produk</h4>
        <div >
            <x-product.form-product />
        </div>
    </div>
    <div class="card-body">

        @if ($errors->any())
        <div class="alert alert-danger d-flex flex-column">
            @foreach ($errors->all() as $error)
            <small class="text-white my-2">{{ $error }}</small>
            @endforeach
        </div>
        @endif
  
        <table class="table table-sm table-responsive" id="table2">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Harga Jual</th>
                    <th>Harga Beli</th>
                    <th>Stok</th>
                    <th>Aktif</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $index => $product)
                <tr>
                  
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->nama_produk }}</td>
                    <td>Rp. {{ number_format($product->harga_jual) }}</td>
                    <td>Rp. {{ number_format($product->harga_beli_pokok) }}</td>
                    <td>{{ number_format($product->stok) }}</td>
                    <td><p class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">
                        {{ $product->is_active ? 'Aktif' : 'Tidak Aktif' }}

                    </p>
                </td>
                    <td>
                        <div>
                            <div class="d-flex align-items-center">
                            <x-product.form-product :id="$product->id" />
                            <a href="{{ route('master-data.product.destroy', $product->id) }}" class="btn btn-danger mx-1"data-confirm-delete="true">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection