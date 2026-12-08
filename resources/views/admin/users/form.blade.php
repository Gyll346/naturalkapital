@extends('layouts.admin')

@php $isEdit = $user->exists; @endphp

@section('title', $isEdit ? 'Edit User - ' . $user->name : 'Tambah User Baru')

@section('content')
    <div style="max-width: 680px; margin: 0 auto;">
        <div style="margin-bottom: 20px;">
            <a href="{{ route('admin.users.index') }}" style="text-decoration: none; color: var(--primary); font-weight: 600; font-size: 13.5px; display: inline-flex; align-items: center; gap: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Daftar User
            </a>
        </div>

        <div class="card-table">
            <h2 style="font-family: 'Montserrat', sans-serif; font-size: 18px; font-weight: 700; color: var(--primary-dark); margin-bottom: 20px;">
                {{ $isEdit ? 'Edit Akun User' : 'Tambah Akun User Baru' }}
            </h2>

            @if (session('error'))
                <div style="background: #ffebe9; color: #cf222e; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; border: 1px solid #ffc1bc;">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="background: #ffebe9; color: #cf222e; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; border: 1px solid #ffc1bc;">
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $isEdit ? route('admin.users.update', $user->id) : route('admin.users.store') }}" method="POST">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap *</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required placeholder="Contoh: Tim Redaksi YNKI">
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email *</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="nama@naturalkapital.or.id">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="role">Role Akses *</label>
                        <select class="form-control" id="role" name="role" required>
                            <option value="editor" {{ old('role', $user->role ?? 'editor') === 'editor' ? 'selected' : '' }}>Editor (Konten, Artikel &amp; Media)</option>
                            <option value="finance" {{ old('role', $user->role ?? '') === 'finance' ? 'selected' : '' }}>Finance (Transparansi &amp; Laporan)</option>
                            <option value="superadmin" {{ old('role', $user->role ?? '') === 'superadmin' ? 'selected' : '' }}>Superadmin (Akses Penuh)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="status">Status Akun *</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="active" {{ old('status', $user->status ?? 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $user->status ?? '') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="password">Kata Sandi {{ $isEdit ? '(Opsional)' : '*' }}</label>
                        <input type="password" class="form-control" id="password" name="password" {{ $isEdit ? '' : 'required' }} minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter">
                        @if ($isEdit)
                            <small style="display: block; color: var(--text-muted); font-size: 12px; margin-top: 4px;">
                                Kosongkan jika tidak ingin mengubah kata sandi.
                            </small>
                        @endif
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi {{ $isEdit ? '' : '*' }}</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" {{ $isEdit ? '' : 'required' }} minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi">
                    </div>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 8px;">
                    <button type="submit" class="btn-action btn-primary" style="padding: 10px 20px;">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan User' }}
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn-action btn-outline" style="padding: 10px 20px;">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
