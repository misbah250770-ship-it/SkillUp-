@extends('admin.layout')

@section('admin_heading', __('app.manage_categories'))

@section('admin_content')
<div class="grid-2" style="align-items:start;">
    <div class="card">
        <h2 style="font-size:1.15rem;margin-bottom:14px;">Tambah Kategori</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama (ID)</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Name (EN)</label>
                <input type="text" name="name_en" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi (ID)</label>
                <input type="text" name="description" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Description (EN)</label>
                <input type="text" name="description_en" class="form-control">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div class="form-group">
                    <label class="form-label">Ikon</label>
                    <input type="text" name="icon" value="book" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Warna Hex</label>
                    <input type="text" name="color" value="#6D5DF6" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn-primary btn-sm">{{ __('app.save') }}</button>
        </form>
    </div>

    <div class="card">
        <h2 style="font-size:1.15rem;margin-bottom:14px;">Daftar Kategori</h2>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Nama</th><th>Kursus</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($categories as $cat)
                        <tr>
                            <td>
                                <strong>{{ $cat->name }}</strong> / {{ $cat->name_en }}
                            </td>
                            <td>{{ $cat->courses_count }}</td>
                            <td>
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-secondary btn-sm">{{ __('app.delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
