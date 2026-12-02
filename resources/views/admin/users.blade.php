@extends('admin.layout')

@section('admin_heading', __('app.manage_users'))

@section('admin_content')
<div class="grid-2" style="align-items:start;">
    <div class="card">
        <h2 style="font-size:1.15rem;margin-bottom:14px;">Tambah Pengguna</h2>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-group"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Kata Sandi</label><input type="password" name="password" class="form-control" required minlength="8"></div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" class="form-control">
                    <option value="student">Student</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" class="btn-primary btn-sm">{{ __('app.create') }}</button>
        </form>
    </div>

    <div class="card">
        <h2 style="font-size:1.15rem;margin-bottom:14px;">Daftar Pengguna ({{ $users->count() }})</h2>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Pengguna</th><th>Role</th><th>XP</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td><strong>{{ $u->name }}</strong><br><span style="font-size:0.78rem;color:var(--text-muted);">{{ $u->email }}</span></td>
                            <td>
                                <form action="{{ route('admin.users.role', $u) }}" method="POST" style="display:flex;gap:6px;">
                                    @csrf @method('PUT')
                                    <select name="role" class="form-control" style="padding:5px 8px;font-size:0.8rem;" onchange="this.form.submit()">
                                        <option value="student" @selected($u->role === 'student')>student</option>
                                        <option value="admin" @selected($u->role === 'admin')>admin</option>
                                    </select>
                                </form>
                            </td>
                            <td>{{ $u->xp }}</td>
                            <td>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-secondary btn-sm">{{ __('app.delete') }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
