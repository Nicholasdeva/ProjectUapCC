@extends('layouts.app')

@section('title', 'Data Barang')
@section('breadcrumb', 'Data Barang')

@section('content')
    <div class="page-heading">
        <div>
            <h1 class="page-title">Data Barang</h1>
            <p class="page-description">Kelola dan pantau seluruh barang inventaris Anda.</p>
        </div>
        @if (auth()->user()?->role === 'admin')
            <button class="btn-primary-custom" type="button" data-bs-toggle="modal" data-bs-target="#createProductModal">
                <i class="bi bi-plus-lg"></i>Tambah Barang
            </button>
        @endif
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
                    @forelse ($products as $product)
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
                                    <button
                                        class="action-button"
                                        type="button"
                                        aria-label="Detail {{ $product['name'] }}"
                                        title="Detail"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailProductModal"
                                        data-detail-product
                                        data-sku="{{ $product['sku'] }}"
                                        data-name="{{ $product['name'] }}"
                                        data-category="{{ $product['category'] }}"
                                        data-supplier="{{ $product['supplier'] }}"
                                        data-stock="{{ $product['stock'] }}"
                                        data-min-stock="{{ $product['min_stock'] }}"
                                        data-unit="{{ $product['unit'] }}"
                                        data-price="{{ $product['purchase_price'] !== null ? 'Rp '.number_format((float) $product['purchase_price'], 0, ',', '.') : '-' }}"
                                        data-description="{{ $product['description'] ?: '-' }}"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @if (auth()->user()?->role === 'admin')
                                        <button
                                            class="action-button"
                                            type="button"
                                            aria-label="Edit {{ $product['name'] }}"
                                            title="Edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editProductModal"
                                            data-edit-product
                                            data-update-url="{{ route('products.update', $product['id']) }}"
                                            data-category-id="{{ $product['category_id'] }}"
                                            data-supplier-id="{{ $product['supplier_id'] ?? '' }}"
                                            data-sku="{{ $product['sku'] }}"
                                            data-name="{{ $product['name'] }}"
                                            data-unit="{{ $product['unit'] }}"
                                            data-stock="{{ $product['stock'] }}"
                                            data-min-stock="{{ $product['min_stock'] }}"
                                            data-price="{{ $product['purchase_price'] ?? '' }}"
                                            data-description="{{ $product['description'] ?? '' }}"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form method="POST" action="{{ route('products.destroy', $product['id']) }}" class="d-inline" onsubmit="return confirm('Hapus barang {{ $product['name'] }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="action-button delete" type="submit" aria-label="Hapus {{ $product['name'] }}" title="Hapus">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="no-results" colspan="7">Belum ada data barang. Klik "Tambah Barang" untuk menambahkan.</td>
                        </tr>
                    @endforelse
                    <tr data-no-results hidden>
                        <td class="no-results" colspan="7">Tidak ada barang yang sesuai dengan pencarian atau kategori.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <span>Data inventaris tersimpan di database</span>
            <span>{{ count($products) }} barang</span>
        </div>
    </section>

    {{-- Modal Tambah Barang --}}
    <div class="modal fade" id="createProductModal" tabindex="-1" aria-labelledby="createProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('products.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="createProductModalLabel">Tambah Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="createSku">Kode Barang (SKU) <span class="text-danger">*</span></label>
                            <input class="form-control" id="createSku" name="sku" type="text" value="{{ old('sku') }}" required placeholder="Contoh: ELK-001">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="createName">Nama Barang <span class="text-danger">*</span></label>
                            <input class="form-control" id="createName" name="name" type="text" value="{{ old('name') }}" required placeholder="Nama barang">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="createCategory">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="createCategory" name="category_id" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($categoryRecords as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="createSupplier">Supplier</label>
                            <select class="form-select" id="createSupplier" name="supplier_id">
                                <option value="">Pilih supplier (opsional)</option>
                                @foreach ($supplierRecords as $sup)
                                    <option value="{{ $sup->id }}" @selected(old('supplier_id') == $sup->id)>{{ $sup->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="createStock">Stok Awal</label>
                            <input class="form-control" id="createStock" name="stock" type="number" min="0" value="{{ old('stock', 0) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="createMinStock">Stok Minimum</label>
                            <input class="form-control" id="createMinStock" name="min_stock" type="number" min="0" value="{{ old('min_stock', 0) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="createUnit">Satuan <span class="text-danger">*</span></label>
                            <input class="form-control" id="createUnit" name="unit" type="text" value="{{ old('unit') }}" required placeholder="unit / pcs / rim">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="createPrice">Harga Beli</label>
                            <input class="form-control" id="createPrice" name="purchase_price" type="number" min="0" step="0.01" value="{{ old('purchase_price') }}" placeholder="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="createDescription">Deskripsi</label>
                            <textarea class="form-control" id="createDescription" name="description" rows="2" placeholder="Keterangan tambahan (opsional)">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Barang --}}
    <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form class="modal-content" id="editProductForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="editProductModalLabel">Edit Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="editSku">Kode Barang (SKU) <span class="text-danger">*</span></label>
                            <input class="form-control" id="editSku" name="sku" type="text" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="editName">Nama Barang <span class="text-danger">*</span></label>
                            <input class="form-control" id="editName" name="name" type="text" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editCategory">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="editCategory" name="category_id" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($categoryRecords as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editSupplier">Supplier</label>
                            <select class="form-select" id="editSupplier" name="supplier_id">
                                <option value="">Pilih supplier (opsional)</option>
                                @foreach ($supplierRecords as $sup)
                                    <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="editStock">Stok</label>
                            <input class="form-control" id="editStock" name="stock" type="number" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="editMinStock">Stok Minimum</label>
                            <input class="form-control" id="editMinStock" name="min_stock" type="number" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="editUnit">Satuan <span class="text-danger">*</span></label>
                            <input class="form-control" id="editUnit" name="unit" type="text" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="editPrice">Harga Beli</label>
                            <input class="form-control" id="editPrice" name="purchase_price" type="number" min="0" step="0.01">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="editDescription">Deskripsi</label>
                            <textarea class="form-control" id="editDescription" name="description" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom">Perbarui Barang</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Detail Barang --}}
    <div class="modal fade" id="detailProductModal" tabindex="-1" aria-labelledby="detailProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="detailProductModalLabel">Detail Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-secondary">Kode (SKU)</dt>
                        <dd class="col-sm-8 fw-semibold" id="detailSku">-</dd>
                        <dt class="col-sm-4 text-secondary">Nama Barang</dt>
                        <dd class="col-sm-8 fw-semibold" id="detailName">-</dd>
                        <dt class="col-sm-4 text-secondary">Kategori</dt>
                        <dd class="col-sm-8" id="detailCategory">-</dd>
                        <dt class="col-sm-4 text-secondary">Supplier</dt>
                        <dd class="col-sm-8" id="detailSupplier">-</dd>
                        <dt class="col-sm-4 text-secondary">Stok / Minimum</dt>
                        <dd class="col-sm-8" id="detailStock">-</dd>
                        <dt class="col-sm-4 text-secondary">Harga Beli</dt>
                        <dd class="col-sm-8" id="detailPrice">-</dd>
                        <dt class="col-sm-4 text-secondary">Deskripsi</dt>
                        <dd class="col-sm-8 mb-0" id="detailDescription">-</dd>
                    </dl>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-edit-product]').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById('editProductForm').action = button.dataset.updateUrl;
            document.getElementById('editSku').value = button.dataset.sku;
            document.getElementById('editName').value = button.dataset.name;
            document.getElementById('editCategory').value = button.dataset.categoryId;
            document.getElementById('editSupplier').value = button.dataset.supplierId;
            document.getElementById('editStock').value = button.dataset.stock;
            document.getElementById('editMinStock').value = button.dataset.minStock;
            document.getElementById('editUnit').value = button.dataset.unit;
            document.getElementById('editPrice').value = button.dataset.price;
            document.getElementById('editDescription').value = button.dataset.description;
        });
    });

    document.querySelectorAll('[data-detail-product]').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById('detailSku').textContent = button.dataset.sku;
            document.getElementById('detailName').textContent = button.dataset.name;
            document.getElementById('detailCategory').textContent = button.dataset.category;
            document.getElementById('detailSupplier').textContent = button.dataset.supplier;
            document.getElementById('detailStock').textContent = `${button.dataset.stock} ${button.dataset.unit} (Min: ${button.dataset.minStock})`;
            document.getElementById('detailPrice').textContent = button.dataset.price;
            document.getElementById('detailDescription').textContent = button.dataset.description;
        });
    });
});
</script>
@endpush
