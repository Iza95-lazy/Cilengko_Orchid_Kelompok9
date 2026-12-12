@extends('layouts.admin')

@section('title', 'Tambah Anggrek Baru')
@section('breadcrumb', 'Tambah Anggrek')

@section('content')
    <!-- PAGE HEADER -->
    <section class="page-head">
        <div>
            <p class="page-head__eyebrow">Katalog Produk</p>
            <h1 class="page-head__title">Tambah Anggrek</h1>
            <p class="page-head__subtitle">Tambahkan koleksi anggrek baru ke dalam katalog Cilengko Orchid.</p>
        </div>
        <div class="page-head__actions">
            <!-- Tombol kembali ke dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="btn-date" style="text-decoration: none;">
                <i class="ph ph-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
        </div>
    </section>

    <!-- FORM SECTION -->
    <div class="panel-card" style="max-width: 800px;">
        <!-- Menampilkan pesan error jika validasi gagal -->
        @if ($errors->any())
            <div style="background-color: #fee2e2; color: #b91c1c; padding: 16px; border-radius: 12px; margin-bottom: 24px;">
                <ul style="list-style-type: disc; padding-left: 20px; margin: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.product.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <!-- Nama Produk -->
                <div class="form-group">
                    <label for="name" style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Nama Anggrek <span style="color: red;">*</span></label>
                    <input type="text" id="name" name="name" value="{{ $product->name }}" class="form-control" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 12px;" placeholder="Contoh: Phalaenopsis White" required>
                </div>

                <!-- SKU -->
                <div class="form-group">
                    <label for="sku" style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Kode SKU <span style="color: red;">*</span></label>
                    <input type="text" id="sku" name="sku" value="{{ $product->sku }}" class="form-control" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 12px;" placeholder="Contoh: CO-PH-005" required>
                </div>

                <!-- Harga -->
                <div class="form-group">
                    <label for="price" style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Harga (Rp) <span style="color: red;">*</span></label>
                    <input type="number" id="price" name="price" value="{{ $product->price }}" class="form-control" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 12px;" placeholder="Contoh: 85000" required>
                </div>

                <!-- Stok -->
                <div class="form-group">
                    <label for="stock" style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Jumlah Stok <span style="color: red;">*</span></label>
                    <input type="number" id="stock" name="stock" value="{{ $product->stock }}" class="form-control" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 12px;" placeholder="Contoh: 20" required>
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label for="status" style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Status Publikasi <span style="color: red;">*</span></label>
                    <select id="status" name="status" class="form-control" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 12px; background-color: white;" required>
                        <option value="" disabled selected>Pilih status</option>
                        <option value="aktif" {{ $product->status == 'aktif' ? 'selected' : '' }}>Aktif (Tampil di Web)</option>
                        <option value="draf" {{ $product->status == 'draf' ? 'selected' : '' }}>Draf (Disembunyikan)</option>
                    </select>
                </div>

                <!-- Gambar (Opsional) -->
                <div class="form-group">
                    <label for="image" style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Foto Anggrek (Opsional)</label>
                    <input type="file" id="image" name="image" class="form-control" style="width: 100%; padding: 10px 16px; border: 1px solid var(--border-color); border-radius: 12px; background-color: white;">
                    <small style="color: var(--text-muted); font-size: 12px; display: block; margin-top: 4px;">Format: JPG, PNG, WEBP. Maks 2MB.</small>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div style="margin-top: 32px; display: flex; gap: 16px;">
                <button type="submit" class="btn-primary-green" style="padding: 14px 32px; font-size: 16px;">
                    <i class="ph ph-floppy-disk" aria-hidden="true"></i>
                    <span>Simpan Produk</span>
                </button>
            </div>
        </form>
    </div>
@endsection