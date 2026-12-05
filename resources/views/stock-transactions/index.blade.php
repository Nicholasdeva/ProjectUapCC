@extends('layouts.app')

@section('title', 'Transaksi Stok')
@section('breadcrumb', 'Transaksi Stok')

@section('content')
    <div class="page-heading">
        <div>
            <h1 class="page-title">Transaksi Stok</h1>
            <p class="page-description">Catat pergerakan stok masuk dari supplier dan stok keluar barang.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn-primary-custom" type="button" data-bs-toggle="modal" data-bs-target="#stockInModal">
                <i class="bi bi-arrow-down-left"></i>Catat Stok Masuk
            </button>
            <button class="btn btn-outline-danger d-inline-flex align-items-center gap-2 fw-semibold" style="border-radius: 8px; font-size: .8rem; padding: 9px 14px;" type="button" data-bs-toggle="modal" data-bs-target="#stockOutModal">
                <i class="bi bi-arrow-up-right"></i>Catat Stok Keluar
            </button>
        </div>
    </div>

    <section class="panel table-panel" aria-label="Riwayat transaksi stok">
        <div class="table-toolbar">
            <div>
                <h2 class="panel-title">Riwayat Transaksi</h2>
                <p class="panel-subtitle">Menampilkan {{ $transactions->count() }} transaksi</p>
            </div>
            <div class="toolbar-filters">
                <label class="search-wrap">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input class="form-control search-input" type="search" placeholder="Cari barang, supplier, catatan..." aria-label="Cari transaksi" data-tx-search>
                </label>
                <select class="form-select filter-select" aria-label="Filter jenis transaksi" data-tx-type-filter>
                    <option value="">Semua jenis</option>
                    <option value="in" @selected($selectedType === 'in')>Stok Masuk</option>
                    <option value="out" @selected($selectedType === 'out')>Stok Keluar</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table inventory-table">
                <thead>
                    <tr>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Barang</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Supplier</th>
                        <th scope="col">Pencatat</th>
                        <th scope="col">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        @php
                            $isIn = $transaction->type === 'in';
                            $txDate = $transaction->transaction_date?->format('d M Y') ?? $transaction->created_at?->format('d M Y');
                        @endphp
                        <tr data-tx-row data-type="{{ $transaction->type }}" data-search="{{ \Illuminate\Support\Str::lower(($transaction->product?->sku ?? '').' '.($transaction->product?->name ?? '').' '.($transaction->supplier?->name ?? '').' '.($transaction->notes ?? '')) }}">
                            <td>{{ $txDate }}</td>
                            <td>
                                <div class="product-cell">
                                    <span class="product-thumb"><i class="bi bi-box-seam"></i></span>
                                    <div>
                                        <div class="product-name">{{ $transaction->product?->name ?? '-' }}</div>
                                        <div class="product-category">{{ $transaction->product?->sku ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($isIn)
                                    <span class="stock-badge">Stok Masuk</span>
                                @else
                                    <span class="stock-badge low" style="background: #fff0ef; color: #cf6c65;">Stok Keluar</span>
                                @endif
                            </td>
                            <td>
                                <span class="activity-quantity {{ $isIn ? 'green' : 'red' }}">
                                    {{ $isIn ? '+' : '-' }}{{ $transaction->quantity }} {{ $transaction->product?->unit ?? 'unit' }}
                                </span>
                            </td>
                            <td>{{ $transaction->supplier?->name ?? '-' }}</td>
                            <td>{{ $transaction->user?->name ?? 'Sistem' }}</td>
                            <td>{{ $transaction->notes ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="no-results" colspan="7">Belum ada transaksi stok. Catat transaksi pertama melalui tombol di atas.</td>
                        </tr>
                    @endforelse
                    <tr data-tx-empty hidden>
                        <td class="no-results" colspan="7">Tidak ada transaksi yang sesuai dengan filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <span>Stok barang diperbarui otomatis secara atomik</span>
            <span>{{ $transactions->count() }} transaksi</span>
        </div>
    </section>

    {{-- Modal Catat Stok Masuk --}}
    <div class="modal fade" id="stockInModal" tabindex="-1" aria-labelledby="stockInModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('stock-transactions.store') }}">
                @csrf
                <input type="hidden" name="type" value="in">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="stockInModalLabel">Catat Stok Masuk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="stockInProduct">Barang <span class="text-danger">*</span></label>
                        <select class="form-select" id="stockInProduct" name="product_id" required>
                            <option value="">Pilih barang</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected(old('type') === 'in' && old('product_id') == $product->id)>
                                    {{ $product->sku }} - {{ $product->name }} (Stok: {{ $product->stock }} {{ $product->unit }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="stockInSupplier">Supplier</label>
                        <select class="form-select" id="stockInSupplier" name="supplier_id">
                            <option value="">Pilih supplier (opsional)</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('type') === 'in' && old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="stockInQuantity">Jumlah Masuk <span class="text-danger">*</span></label>
                            <input class="form-control" id="stockInQuantity" name="quantity" type="number" min="1" value="{{ old('type') === 'in' ? old('quantity') : '' }}" required placeholder="Minimal 1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="stockInDate">Tanggal Transaksi</label>
                            <input class="form-control" id="stockInDate" name="transaction_date" type="date" value="{{ old('type') === 'in' ? old('transaction_date', now()->toDateString()) : now()->toDateString() }}">
                        </div>
                    </div>
                    <div>
                        <label class="form-label" for="stockInNotes">Keterangan</label>
                        <textarea class="form-control" id="stockInNotes" name="notes" rows="2" placeholder="Nomor PO / catatan penerimaan">{{ old('type') === 'in' ? old('notes') : '' }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom">Simpan Stok Masuk</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Catat Stok Keluar --}}
    <div class="modal fade" id="stockOutModal" tabindex="-1" aria-labelledby="stockOutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('stock-transactions.store') }}">
                @csrf
                <input type="hidden" name="type" value="out">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="stockOutModalLabel">Catat Stok Keluar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="stockOutProduct">Barang <span class="text-danger">*</span></label>
                        <select class="form-select" id="stockOutProduct" name="product_id" required>
                            <option value="">Pilih barang</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected(old('type') === 'out' && old('product_id') == $product->id)>
                                    {{ $product->sku }} - {{ $product->name }} (Tersedia: {{ $product->stock }} {{ $product->unit }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="stockOutQuantity">Jumlah Keluar <span class="text-danger">*</span></label>
                            <input class="form-control" id="stockOutQuantity" name="quantity" type="number" min="1" value="{{ old('type') === 'out' ? old('quantity') : '' }}" required placeholder="Tidak melebihi stok">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="stockOutDate">Tanggal Transaksi</label>
                            <input class="form-control" id="stockOutDate" name="transaction_date" type="date" value="{{ old('type') === 'out' ? old('transaction_date', now()->toDateString()) : now()->toDateString() }}">
                        </div>
                    </div>
                    <div>
                        <label class="form-label" for="stockOutNotes">Keterangan</label>
                        <textarea class="form-control" id="stockOutNotes" name="notes" rows="2" placeholder="Tujuan / pemakaian barang">{{ old('type') === 'out' ? old('notes') : '' }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-semibold" style="border-radius: 8px; font-size: .8rem; padding: 9px 14px;">Simpan Stok Keluar</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('[data-tx-search]');
    const typeFilter = document.querySelector('[data-tx-type-filter]');
    const rows = Array.from(document.querySelectorAll('[data-tx-row]'));
    const emptyRow = document.querySelector('[data-tx-empty]');

    if (!searchInput || !typeFilter || rows.length === 0) {
        return;
    }

    const filterTransactions = () => {
        const term = searchInput.value.trim().toLocaleLowerCase();
        const selectedType = typeFilter.value;
        let visible = 0;

        rows.forEach((row) => {
            const matchSearch = row.dataset.search.includes(term);
            const matchType = selectedType === '' || row.dataset.type === selectedType;
            const show = matchSearch && matchType;
            row.hidden = !show;
            visible += Number(show);
        });

        if (emptyRow) {
            emptyRow.hidden = visible !== 0;
        }
    };

    searchInput.addEventListener('input', filterTransactions);
    typeFilter.addEventListener('change', filterTransactions);
});
</script>
@endpush
