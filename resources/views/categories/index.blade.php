@extends('layouts.app')

@section('title', 'Kategori')
@section('breadcrumb', 'Kategori')

@section('content')
    <div class="page-heading">
        <div>
            <h1 class="page-title">Kategori Barang</h1>
            <p class="page-description">Kelola kelompok kategori untuk mengorganisasi data barang.</p>
        </div>
        <button class="btn-primary-custom" type="button" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
            <i class="bi bi-plus-lg"></i>Tambah Kategori
        </button>
    </div>

    <section class="panel table-panel" aria-label="Daftar kategori barang">
        <div class="table-toolbar">
            <div>
                <h2 class="panel-title">Daftar Kategori</h2>
                <p class="panel-subtitle">Menampilkan {{ $categories->count() }} kategori</p>
            </div>
            <div class="toolbar-filters">
                <label class="search-wrap">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input class="form-control search-input" type="search" placeholder="Cari nama kategori..." aria-label="Cari kategori" data-simple-search>
                </label>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table inventory-table">
                <thead>
                    <tr>
                        <th scope="col">Nama Kategori</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col">Jumlah Barang</th>
                        <th scope="col"><span class="visually-hidden">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr data-search-row data-search="{{ \Illuminate\Support\Str::lower($category->name.' '.($category->description ?? '')) }}">
                            <td>
                                <div class="product-cell">
                                    <span class="product-thumb"><i class="bi bi-tags"></i></span>
                                    <div class="product-name">{{ $category->name }}</div>
                                </div>
                            </td>
                            <td>{{ $category->description ?: '-' }}</td>
                            <td>
                                <span class="stock-badge">{{ $category->products_count }} barang</span>
                            </td>
                            <td>
                                <div class="action-buttons justify-content-end">
                                    <button
                                        class="action-button"
                                        type="button"
                                        aria-label="Edit {{ $category->name }}"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editCategoryModal"
                                        data-edit-category
                                        data-update-url="{{ route('categories.update', $category) }}"
                                        data-name="{{ $category->name }}"
                                        data-description="{{ $category->description ?? '' }}"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="action-button delete" type="submit" aria-label="Hapus {{ $category->name }}" title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="no-results" colspan="4">Belum ada data kategori. Klik "Tambah Kategori" untuk menambahkan.</td>
                        </tr>
                    @endforelse
                    <tr data-simple-empty hidden>
                        <td class="no-results" colspan="4">Tidak ada kategori yang sesuai dengan pencarian.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            <span>Data kategori tersimpan di database</span>
            <span>{{ $categories->count() }} kategori</span>
        </div>
    </section>

    {{-- Modal Tambah Kategori --}}
    <div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('categories.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="createCategoryModalLabel">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="createCategoryName">Nama Kategori <span class="text-danger">*</span></label>
                        <input class="form-control" id="createCategoryName" name="name" type="text" value="{{ old('name') }}" required placeholder="Contoh: Elektronik">
                    </div>
                    <div>
                        <label class="form-label" for="createCategoryDescription">Deskripsi</label>
                        <textarea class="form-control" id="createCategoryDescription" name="description" rows="3" placeholder="Keterangan kategori (opsional)">{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Kategori --}}
    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="editCategoryForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="editCategoryModalLabel">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="editCategoryName">Nama Kategori <span class="text-danger">*</span></label>
                        <input class="form-control" id="editCategoryName" name="name" type="text" required>
                    </div>
                    <div>
                        <label class="form-label" for="editCategoryDescription">Deskripsi</label>
                        <textarea class="form-control" id="editCategoryDescription" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-custom">Perbarui Kategori</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-edit-category]').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById('editCategoryForm').action = button.dataset.updateUrl;
            document.getElementById('editCategoryName').value = button.dataset.name;
            document.getElementById('editCategoryDescription').value = button.dataset.description;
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
