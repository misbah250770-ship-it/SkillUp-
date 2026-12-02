@extends('admin.layout')

@section('admin_heading', 'Moderasi Ulasan, Forum & Pesan Kontak')

@section('admin_content')
<div style="display:flex;flex-direction:column;gap:24px;">
    <div class="card">
        <h2 style="font-size:1.15rem;margin-bottom:14px;">{{ __('app.moderate_reviews') }}</h2>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Pelajar</th><th>Kursus</th><th>Rating</th><th>Komentar</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($reviews as $rev)
                        <tr>
                            <td>{{ $rev->user->name }}</td>
                            <td>{{ Str::limit($rev->course->title, 26) }}</td>
                            <td>{{ $rev->rating }} &#9733;</td>
                            <td>{{ Str::limit($rev->comment, 60) }}</td>
                            <td><span class="badge {{ $rev->is_approved ? 'badge-mint' : 'badge-amber' }}">{{ $rev->is_approved ? 'Approved' : 'Hidden' }}</span></td>
                            <td style="display:flex;gap:6px;">
                                <form action="{{ route('admin.reviews.toggle', $rev) }}" method="POST">@csrf<button class="btn-secondary btn-sm" type="submit">Toggle</button></form>
                                <form action="{{ route('admin.reviews.destroy', $rev) }}" method="POST">@csrf @method('DELETE')<button class="btn-secondary btn-sm" type="submit">{{ __('app.delete') }}</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size:1.15rem;margin-bottom:14px;">{{ __('app.moderate_discussions') }}</h2>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Pelajar</th><th>Kursus</th><th>Topik</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($discussions as $disc)
                        <tr>
                            <td>{{ $disc->user->name }}</td>
                            <td>{{ Str::limit($disc->course->title, 24) }}</td>
                            <td>{{ Str::limit($disc->title ?: $disc->body, 55) }}</td>
                            <td>
                                <span class="badge {{ $disc->is_resolved ? 'badge-mint' : 'badge-amber' }}">{{ $disc->is_resolved ? 'Resolved' : 'Open' }}</span>
                                @if($disc->is_hidden)<span class="badge badge-primary">Hidden</span>@endif
                            </td>
                            <td style="display:flex;gap:6px;">
                                <form action="{{ route('admin.discussions.resolve', $disc) }}" method="POST">@csrf<button class="btn-secondary btn-sm" type="submit">Resolve</button></form>
                                <form action="{{ route('admin.discussions.toggle', $disc) }}" method="POST">@csrf<button class="btn-secondary btn-sm" type="submit">Hide/Show</button></form>
                                <form action="{{ route('admin.discussions.destroy', $disc) }}" method="POST">@csrf @method('DELETE')<button class="btn-secondary btn-sm" type="submit">{{ __('app.delete') }}</button></form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 style="font-size:1.15rem;margin-bottom:14px;">{{ __('app.contact_messages') }}</h2>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Pengirim</th><th>Subjek</th><th>Pesan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($contacts as $msg)
                        <tr>
                            <td><strong>{{ $msg->name }}</strong><br><span style="font-size:0.78rem;color:var(--text-muted);">{{ $msg->email }}</span></td>
                            <td>{{ $msg->subject }}</td>
                            <td>{{ Str::limit($msg->message, 70) }}</td>
                            <td><span class="badge {{ $msg->is_read ? 'badge-mint' : 'badge-amber' }}">{{ $msg->is_read ? 'Dibaca' : 'Baru' }}</span></td>
                            <td>
                                @if(!$msg->is_read)
                                    <form action="{{ route('admin.contacts.read', $msg) }}" method="POST">@csrf<button class="btn-secondary btn-sm" type="submit">Tandai Dibaca</button></form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="color:var(--text-muted);">Belum ada pesan masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
