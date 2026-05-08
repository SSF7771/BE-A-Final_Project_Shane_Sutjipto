@extends('layouts.main')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white p-3">
                        <h5 class="mb-0">Tambah Barang Baru</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Kategori Barang</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" name="name" class="form-control" minlength="5" maxlength="80" required>
                                <small class="text-muted">Minimal 5 huruf, maksimal 80 huruf.</small>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Harga Barang (Rp)</label>
                                    <input type="number" name="price" class="form-control" min="1" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jumlah Barang</label>
                                    <input type="number" name="quantity" class="form-control" min="0" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Foto Barang</label>
                                <input type="file" name="image" class="form-control" accept="image/*" required>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.index') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary px-5">Simpan Barang</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection