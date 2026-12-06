@extends('admin.layouts.app')

@section('title', 'Manajemen User - Admin')

@section('content')
<header class="page-heading">
    <div class="page-heading-bar">
        <div>
            <span class="page-heading-eyebrow">Admin</span>
            <h1>Manajemen User</h1>
            <p>Ubah nama, email dan peran akun, atau hapus akun.</p>
        </div>
    </div>
</header>

{{-- session('error') is shown once by the admin layout; validation errors from the edit modal land here --}}
@if($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Perubahan belum disimpan.</strong> {{ $errors->first() }}
    </div>
@endif

<section class="card-simaksi mb-4" aria-labelledby="userListHeading">
    <div class="card-header">
        <h2 class="h5 mb-0 fw-bold" id="userListHeading"><i class="fas fa-users me-2 simaksi-icon" aria-hidden="true"></i>Daftar User</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-stack" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td data-label="ID">{{ $user->id }}</td>
                        <td data-label="Nama Lengkap" class="fw-semibold text-break">{{ $user->nama_lengkap }}</td>
                        <td data-label="Email" class="text-break">{{ $user->email }}</td>
                        <td data-label="Role">
                            <span class="badge badge-{{ $user->role == 'admin' ? 'primary' : 'secondary' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td data-label="Dibuat">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td data-label="Aksi" class="table-stack-actions">
                            <div class="d-flex flex-wrap gap-2 admin-actions">
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $user->id }}">
                                    <i class="fas fa-edit me-1" aria-hidden="true"></i>Edit
                                </button>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="m-0" data-confirm-message="Yakin ingin menghapus user ini?" data-confirm-title="Konfirmasi Hapus" data-confirm-ok="Ya, hapus" data-confirm-icon="warning">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">
                                        <i class="fas fa-trash me-1" aria-hidden="true"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada user.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- Edit modals live outside the table: a <div> inside <tbody> is invalid HTML --}}
@foreach($users as $user)
<div class="modal fade" id="editModal{{ $user->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $user->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="editModalLabel{{ $user->id }}">Edit User</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" data-confirm-message="Simpan perubahan user ini?" data-confirm-title="Konfirmasi Perubahan" data-confirm-ok="Ya, simpan">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_lengkap{{ $user->id }}" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap{{ $user->id }}" name="nama_lengkap" value="{{ $user->nama_lengkap }}" data-validate="name" minlength="3" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label for="email{{ $user->id }}" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email{{ $user->id }}" name="email" value="{{ $user->email }}" data-validate="email" maxlength="100" required>
                    </div>
                    <div>
                        <label for="role{{ $user->id }}" class="form-label">Role</label>
                        <select class="form-select" id="role{{ $user->id }}" name="role" required>
                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-simaksi-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
