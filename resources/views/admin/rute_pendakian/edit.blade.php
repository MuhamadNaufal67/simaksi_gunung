@extends('admin.layouts.app')

@section('title', 'Edit Rute Pendakian - Admin')

@section('content')
<div class="admin-form-page">
    <header class="page-heading">
        <div class="page-heading-bar">
            <div>
                <span class="page-heading-eyebrow">Admin</span>
                <h1>Edit Rute Pendakian</h1>
                <p>Lengkapi data lalu simpan.</p>
            </div>
            <div class="page-heading-actions">
                <a href="{{ route('admin.rute-pendakian.index') }}" class="btn btn-outline-secondary"><i class="fa fa-arrow-left me-2" aria-hidden="true"></i>Kembali</a>
            </div>
        </div>
    </header>

    <form action="{{ route('admin.rute-pendakian.update', $rute_pendakian->id_rute) }}" method="POST" class="card-simaksi p-3 p-md-4" data-confirm-message="Simpan perubahan data rute ini?" data-confirm-title="Konfirmasi Perubahan" data-confirm-ok="Ya, simpan">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label for="gunung_id" class="form-label fw-bold">Gunung</label>
                <select name="gunung_id" id="gunung_id" class="form-select @error('gunung_id') is-invalid @enderror" required @error('gunung_id') aria-describedby="gunung_id-error" @enderror>
                    <option value="">Pilih Gunung</option>
                    @foreach($gunungs as $gunung)
                        <option value="{{ $gunung->id_gunung }}" {{ old('gunung_id', $rute_pendakian->gunung_id) == $gunung->id_gunung ? 'selected' : '' }}>
                            {{ $gunung->nama_gunung }}
                        </option>
                    @endforeach
                </select>
                @error('gunung_id') <div id="gunung_id-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="nama_rute" class="form-label fw-bold">Nama Rute</label>
                <input type="text" name="nama_rute" id="nama_rute" class="form-control @error('nama_rute') is-invalid @enderror" value="{{ old('nama_rute', $rute_pendakian->nama_rute) }}" data-validate="name" minlength="3" maxlength="100" required @error('nama_rute') aria-describedby="nama_rute-error" @enderror>
                @error('nama_rute') <div id="nama_rute-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="harga" class="form-label fw-bold">Harga (Rp)</label>
                <input type="number" name="harga" id="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $rute_pendakian->harga) }}" min="0" data-validate="price" required @error('harga') aria-describedby="harga-error" @enderror>
                @error('harga') <div id="harga-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror" @error('deskripsi') aria-describedby="deskripsi-error" @enderror>{{ old('deskripsi', $rute_pendakian->deskripsi) }}</textarea>
                @error('deskripsi') <div id="deskripsi-error" class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end mt-4 pt-3 border-top">
            <a href="{{ route('admin.rute-pendakian.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-simaksi-primary px-4"><i class="fa fa-floppy-disk me-2" aria-hidden="true"></i>Perbarui</button>
        </div>
    </form>
</div>
@endsection
