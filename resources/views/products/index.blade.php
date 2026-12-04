@extends('layouts.app')

@section('title', 'Data Barang')
@section('breadcrumb', 'Data Barang')

@section('content')
    <div class="page-heading">
        <div>
            <h1 class="page-title">Data Barang</h1>
            <p class="page-description">Kelola dan pantau seluruh barang inventaris Anda.</p>
        </div>
        <button class="btn-primary-custom" type="button">
            <i class="bi bi-plus-lg"></i>Tambah Barang
        </button>
    </div>

    <section class="panel table-panel" aria-label="Daftar barang inventaris">
        <div class="table-toolbar">
            <div>
                <h2 class="panel-title">Daftar Inventaris</h2>
                <p class="panel-subtitle">Menampilkan <span data-visible-count>{{ count($products) }}</span> barang</p>
            </div>
            <div class="toolbar-filters">
                <label class="search-wrap">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input class="form-control search-input" type="search" placeholder="Cari nama atau kode barang..." aria-label="Cari barang" data-product-search>
                </label>
                <select class="form-select filter-select" aria-label="Filter kategori" data-category-filter>
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table inventory-table">
                <thead>
                    <tr>
                        <th scope="col">Kode Barang</th>
                        <th scope="col">Nama Barang</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Supplier</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Satuan</th>
                        <th scope="col"><span class="visually-hidden">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr data-product-row data-search="{{ \Illuminate\Support\Str::lower($product['sku'].' '.$product['name'].' '.$product['supplier']) }}" data-category="{{ $product['category'] }}">
                            <td><span class="sku-label">{{ $product['sku'] }}</span></td>
                            <td>
                                <div class="product-cell">
                                    <span class="product-thumb"><i class="bi bi-box-seam"></i></span>
                                    <div>
                                        <div class="product-name">{{ $product['name'] }}</div>
                                        <div class="product-category">{{ $product['category'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product['category'] }}</td>
                            <td>{{ $product['supplier'] }}</td>
                            <td>
                                <span class="stock-value">{{ $product['stock'] }}</span>
                                @if ($product['stock'] <= $product['min_stock'])
                                    <span class="stock-badge low">Menipis</span>
                                @else
                                    <span class="stock-badge">Aman</span>
                                @endif
                            </td>
                            <td>{{ $product['unit'] }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="action-button" type="button" aria-label="Detail {{ $product['name'] }}" title="Detail"><i class="bi bi-eye"></i></button>
                                    <button class="action-button" type="button" aria-label="Edit {{ $product['name'] }}" title="Edit"><i class="bi bi-pencil"></i></button>
                                    <button class="action-button delete" type="button" aria-label="Hapus {{ $product['name'] }}" title="Hapus"><i class="bi bi-trash3"></i></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-no-results hidden>
                        <td class="no-results" colspan="7">Tidak ada barang yang sesuai dengan pencarian atau kategori.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <span>Data contoh untuk pratinjau tampilan</span>
            <span>{{ count($products) }} barang</span>
        </div>
    </section>
@endsection
