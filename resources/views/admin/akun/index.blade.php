@extends('layouts.panel')
@section('title', 'Kelola Akun')
@section('content')
<div class="row-between">
    <h1>Akun Pengguna</h1>
    <a class="btn btn-sm" href="{{ route('admin.akun.create') }}">+ Daftarkan Akun</a>
</div>
<form class="card filter" method="GET">
    <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau username">
    <button class="btn btn-sm">Cari</button>
</form>
@foreach ($akun as $a)
    <article class="card item">
        <div class="row-between"><strong>{{ $a->name }}</strong><span class="pill {{ $a->is_active ? 'normal' : 'peringatan' }}">{{ $a->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
        <small class="muted">&#64;{{ $a->username }} · {{ $a->email }} · {{ $a->roleLabel() }}</small>
        <div class="actions">
            <a class="btn btn-sm btn-light" href="{{ route('admin.akun.edit', $a) }}">Ubah</a>
            @unless ($a->is(auth()->user()))
                <form method="POST" action="{{ route('admin.akun.destroy', $a) }}" data-confirm="Hapus akun {{ $a->name }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
            @endunless
        </div>
    </article>
@endforeach
{{ $akun->links() }}
@endsection
