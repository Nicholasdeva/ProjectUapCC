@extends('layouts.app')

@section('title', 'Supplier')
@section('breadcrumb', 'Supplier')

@section('content')
    <div class="page-heading">
        <div>
            <h1 class="page-title">Data Supplier</h1>
            <p class="page-description">Kelola daftar pemasok barang dan informasi kontak mereka.</p>
        </div>
        <button class="btn-primary-custom" type="button" data-bs-toggle="modal" data-bs-target="#createSupplierModal">
            <i class="bi bi-plus-lg"></i>Tambah Supplier
        </button>
    </div>

    <section class="panel table-panel" aria-label="Daftar supplier">
        <div class="table-toolbar">
            <div>
                <h2 class="panel-title">Daftar Supplier</h2>
                <p class="panel-subtitle">Menampilkan {{ $suppliers->count() }} supplier</p>
            </div>
            <div class="toolbar-filters">
                <label class="search-wrap">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input class="form-control search-input" type="search" placeholder="Cari nama atau kontak supplier..." aria-label="Cari supplier" data-simple-search>
                </label>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table inventory-table">
                <thead>
                    <tr>
                        <th scope="col">Nama Supplier</th>
                        <th scope="col">Telepon</th>
                        <th scope="col">Email</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">Barang</th>
                        <th scope="col"><span class="visually-hidden">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr data-search-row data-search="{{ \Illuminate\Support\Str::lower($supplier->name.' '.($supplier->phone ?? '').' '.($supplier->email ?? '').' '.($supplier->address ?? '')) }}">
                            <td>
                                <div class="product-cell">
                                    <span class="product-thumb"><i class="bi bi-truck"></i></span>
                                    <div class="product-name">{{ $supplier->name }}</div>
                                </div>
                            </td>
                            <td>{{ $supplier->phone ?: '-' }}</td>
                            <td>{{ $supplier->email ?: '-' }}</td>
                            <td>{{ $supplier->address ?: '-' }}</td>
                            <td><span class="stock-badge">{{ $supplier->products_count }} barang</span></td>
                            <td>
                                <div class="action-buttons justify-content-end">
                                    <button
                                        class="action-button"
                                        type="button"
                                        aria-label="Edit {{ $supplier->name }}"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editSupplierModal"
                                        data-edit-supplier
                                        data-update-url="{{ route('suppliers.update', $supplier) }}"
                                        data-name="{{ $supplier->name }}"
                                        data-phone="{{ $supplier->phone ?? '' }}"
                                        data-email="{{ $supplier->email ?? '' }}"
                                        data-address="{{ $supplier->address ?? '' }}"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="d-inline" onsubmit="return confirm('Hapus supplier {{ $supplier->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="action-button delete" type="submit" aria-label="Hapus {{ $supplier->name }}" title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="no-results" colspan="6">Belum ada data supplier. Klik "Tambah Supplier" untuk menambahkan.</td>
                        </tr>
                    @endforelse
                    <tr data-simple-empty hidden>
                        <td class="no-results" colspan="6">Tidak ada supplier yang sesuai dengan pencarian.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <span>Data supplier tersimpan di database</span>
            <span>{{ $suppliers->count() }} supplier</span>
        </div>
    </section>

    {{-- Modal Tambah Supplier --}}
    <div class="modal fade" id="createSupplierModal" tabindex="-1" aria-labelledby="createSupplierModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('suppliers.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="createSupplierModalLabel">Tambah Supplier</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="createSupplierName">Nama Supplier <span class="text-danger">*</span></label>
                        <input class="form-control" id="createSupplierName" name="name" type="text" value="{{ old('name') }}" required placeholder="Contoh: PT Sumber Teknologi">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="createSupplierPhone">No. Telepon</label>
                            <input class="form-control" id="createSupplierPhone" name="phone" type="text" value="{{ old('phone') }}" placeholder="0812...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="createSupplierEmail">Email</label>
                            <input class="form-control" id="createSupplierEmail" name="email" type="email" value="{{ old('email') }}" placeholder="email@supplier.com">
                        </div>
                    </div>
                    <div>
                        <label class="form-label" for="createSupplierAddress">Alamat</label>
                        <textarea class="form-control" id="createSupplierAddress" name="address" rows="3" placeholder="Alamat lengkap supplier">{{ old('address') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom">Simpan Supplier</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Supplier --}}
    <div class="modal fade" id="editSupplierModal" tabindex="-1" aria-labelledby="editSupplierModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="editSupplierForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="editSupplierModalLabel">Edit Supplier</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="editSupplierName">Nama Supplier <span class="text-danger">*</span></label>
                        <input class="form-control" id="editSupplierName" name="name" type="text" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="editSupplierPhone">No. Telepon</label>
                            <input class="form-control" id="editSupplierPhone" name="phone" type="text">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="editSupplierEmail">Email</label>
                            <input class="form-control" id="editSupplierEmail" name="email" type="email">
                        </div>
                    </div>
                    <div>
                        <label class="form-label" for="editSupplierAddress">Alamat</label>
                        <textarea class="form-control" id="editSupplierAddress" name="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom">Perbarui Supplier</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-edit-supplier]').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById('editSupplierForm').action = button.dataset.updateUrl;
            document.getElementById('editSupplierName').value = button.dataset.name;
            document.getElementById('editSupplierPhone').value = button.dataset.phone;
            document.getElementById('editSupplierEmail').value = button.dataset.email;
            document.getElementById('editSupplierAddress').value = button.dataset.address;
        });
    });

    const searchInput = document.querySelector('[data-simple-search]');
    const rows = Array.from(document.querySelectorAll('[data-search-row]'));
    const emptyRow = document.querySelector('[data-simple-empty]');

    if (searchInput && rows.length > 0) {
        searchInput.addEventListener('input', () => {
            const term = searchInput.value.trim().toLocaleLowerCase();
            let visible = 0;

            rows.forEach((row) => {
                const match = row.dataset.search.includes(term);
                row.hidden = !match;
                visible += Number(match);
            });

            if (emptyRow) {
                emptyRow.hidden = visible !== 0;
            }
        });
    }
});
</script>
@endpush
