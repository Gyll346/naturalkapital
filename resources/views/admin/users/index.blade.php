@extends('layouts.admin')

@section('title', 'Manajemen User CMS')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
        <div>
            <h2 style="font-family: 'Montserrat', sans-serif; font-size: 20px; font-weight: 700; color: var(--primary-dark); margin: 0 0 4px;">
                Manajemen Akun &amp; Role CMS
            </h2>
            <p style="font-size: 13px; color: var(--text-muted); margin: 0;">
                Kelola akun administrator, editor redaksi, dan staf keuangan beserta status aktifnya.
            </p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="btn-action btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Tambah User Baru
        </a>
    </div>

    @if (session('success'))
        <div style="background: #dafbe1; color: #1a7f37; padding: 12px 16px; border-radius: 8px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="background: #ffebe9; color: #cf222e; padding: 12px 16px; border-radius: 8px; font-weight: 600; margin-bottom: 20px; border: 1px solid #ffc1bc;">
            {{ session('error') }}
        </div>
    @endif

    <div class="card-table">
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <form action="{{ route('admin.users.index') }}" method="GET" style="display: flex; gap: 10px; flex-grow: 1; max-width: 680px; flex-wrap: wrap;">
                <select name="role" class="form-control" style="width: auto; padding: 8px 12px; font-size: 13px;">
                    <option value="">Semua Role</option>
                    <option value="superadmin" {{ request('role') === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                    <option value="editor" {{ request('role') === 'editor' ? 'selected' : '' }}>Editor</option>
                    <option value="finance" {{ request('role') === 'finance' ? 'selected' : '' }}>Finance</option>
                </select>
                <select name="status" class="form-control" style="width: auto; padding: 8px 12px; font-size: 13px;">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="form-control" style="flex: 1; min-width: 180px; padding: 8px 12px; font-size: 13px;">
                <button type="submit" class="btn-action btn-primary" style="padding: 8px 14px; font-size: 13px;">
                    Filter
                </button>
                @if (request('search') || request('role') || request('status'))
                    <a href="{{ route('admin.users.index') }}" class="btn-action btn-outline" style="padding: 8px 12px; font-size: 13px;">Reset</a>
                @endif
            </form>

            <div style="font-size: 12.5px; color: var(--text-muted);">
                Total: <strong>{{ $users->total() }}</strong> akun
            </div>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        <tr>
                            <td>
                                <strong style="color: var(--primary-dark);">{{ $item->name }}</strong>
                                @if ($item->id === auth()->id())
                                    <span style="font-size: 11px; color: var(--primary); font-weight: 600; margin-left: 4px;">(Akun Anda)</span>
                                @endif
                            </td>
                            <td>{{ $item->email }}</td>
                            <td>
                                @php
                                    $roleBadge = match ($item->role) {
                                        'superadmin' => 'background: #eaf5ee; color: #0F5132;',
                                        'finance' => 'background: #fef7e6; color: #b45309;',
                                        default => 'background: #eff6ff; color: #1d4ed8;',
                                    };
                                @endphp
                                <span class="badge" style="{{ $roleBadge }}">{{ ucfirst($item->role) }}</span>
                            </td>
                            <td>
                                @if ($item->status === 'active')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td style="font-size: 12.5px; color: var(--text-muted); white-space: nowrap;">
                                {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <a href="{{ route('admin.users.edit', $item->id) }}" class="btn-action btn-outline" style="padding: 5px 10px; font-size: 12px;">
                                        Edit
                                    </a>

                                    @if ($item->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ addslashes($item->name) }}?');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action" style="padding: 5px 8px; font-size: 12px; background: #fff1f2; color: #e11d48; border: 1px solid #fecdd3;" title="Hapus User">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 36px 20px; color: var(--text-muted);">
                                Tidak ada data user yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid var(--border);">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
