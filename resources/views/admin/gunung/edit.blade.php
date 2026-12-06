@extends('admin.layouts.app')

@section('title', 'Edit Gunung - Admin')

@section('content')
<div class="admin-form-page">
    <header class="page-heading">
        <div class="page-heading-bar">
            <div>
                <span class="page-heading-eyebrow">Admin</span>
                <h1>Edit Data Gunung</h1>
                <p>Lengkapi data lalu simpan.</p>
            </div>
            <div class="page-heading-actions">
                <a href="{{ route('admin.gunung.index') }}" class="btn btn-outline-secondary"><i class="fa fa-arrow-left me-2" aria-hidden="true"></i>Kembali</a>
            </div>
        </div>
    </header>

    <form action="{{ route('admin.gunung.update', $gunung->id_gunung) }}" method="POST" enctype="multipart/form-data" class="card-simaksi p-3 p-md-4" data-confirm-message="Simpan perubahan data gunung ini?" data-confirm-title="Konfirmasi Perubahan" data-confirm-ok="Ya, simpan">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label for="nama_gunung" class="form-label fw-bold">Nama Gunung</label>
                <input type="text" name="nama_gunung" id="nama_gunung" class="form-control @error('nama_gunung') is-invalid @enderror" value="{{ old('nama_gunung', $gunung->nama_gunung) }}" data-validate="name" minlength="3" maxlength="100" required @error('nama_gunung') aria-describedby="nama_gunung-error" @enderror>
                @error('nama_gunung') <div id="nama_gunung-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="lokasi" class="form-label fw-bold">Lokasi</label>
                <input type="text" name="lokasi" id="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $gunung->lokasi) }}" data-validate="name" minlength="3" maxlength="120" required @error('lokasi') aria-describedby="lokasi-error" @enderror>
                @error('lokasi') <div id="lokasi-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="latitude" class="form-label fw-bold">Latitude</label>
                <input type="text" name="latitude" id="latitude" class="form-control @error('latitude') is-invalid @enderror" placeholder="Contoh: -8.1083" value="{{ old('latitude', $gunung->latitude) }}" @error('latitude') aria-describedby="latitude-error" @enderror>
                @error('latitude') <div id="latitude-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="longitude" class="form-label fw-bold">Longitude</label>
                <input type="text" name="longitude" id="longitude" class="form-control @error('longitude') is-invalid @enderror" placeholder="Contoh: 112.9075" value="{{ old('longitude', $gunung->longitude) }}" @error('longitude') aria-describedby="longitude-error" @enderror>
                @error('longitude') <div id="longitude-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="ketinggian" class="form-label fw-bold">Ketinggian (mdpl)</label>
                <input type="number" name="ketinggian" id="ketinggian" class="form-control @error('ketinggian') is-invalid @enderror" value="{{ old('ketinggian', $gunung->ketinggian) }}" min="1" data-validate="quantity" required @error('ketinggian') aria-describedby="ketinggian-error" @enderror>
                @error('ketinggian') <div id="ketinggian-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="harga_simaksi" class="form-label fw-bold">Harga SIMAKSI (Rp)</label>
                <input type="number" name="harga_simaksi" id="harga_simaksi" class="form-control @error('harga_simaksi') is-invalid @enderror" value="{{ old('harga_simaksi', $gunung->harga_simaksi) }}" min="0" data-validate="price" @error('harga_simaksi') aria-describedby="harga_simaksi-error" @enderror>
                @error('harga_simaksi') <div id="harga_simaksi-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror" @error('deskripsi') aria-describedby="deskripsi-error" @enderror>{{ old('deskripsi', $gunung->deskripsi) }}</textarea>
                @error('deskripsi') <div id="deskripsi-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label for="gambar" class="form-label fw-bold">Gambar Gunung</label>
                @if($gunung->gambar)
                    <img src="{{ asset('images/gunung/' . $gunung->gambar) }}" alt="Gambar {{ $gunung->nama_gunung }} saat ini" width="160" height="120" class="d-block mb-2 rounded simaksi-cover">
                @endif
                <input type="file" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror" accept=".jpg,.jpeg,.png" data-validate="file" data-allowed-ext="jpg,jpeg,png" @error('gambar') aria-describedby="gambar-help gambar-error" @else aria-describedby="gambar-help" @enderror>
                <div id="gambar-help" class="form-text">JPG atau PNG, maksimal 2 MB. Kosongkan jika tidak diganti.</div>
                @error('gambar') <div id="gambar-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end mt-4 pt-3 border-top">
            <a href="{{ route('admin.gunung.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-simaksi-primary px-4"><i class="fa fa-floppy-disk me-2" aria-hidden="true"></i>Perbarui</button>
        </div>
    </form>
</div>
@endsection
