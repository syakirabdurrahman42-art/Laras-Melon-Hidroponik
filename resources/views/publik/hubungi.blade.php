@extends('layouts.publik')
@section('title', 'Hubungi Pemilik')
@section('content')
<header class="kepala">
    <div class="wrap">
        <span class="tag">Hubungi Pemilik</span>
        <h1>Mari ngobrol soal melon.</h1>
        <p>Untuk permohonan penelitian, PKL, kunjungan, pembelian, atau keperluan lain.</p>
    </div>
</header>

<div class="wrap">
    @include('layouts.flash')
</div>

<section class="blok">
    <div class="wrap grid kontak">
        <aside class="card gelap">
            <h3>Alamat kebun</h3>
            <p class="muted">{{ $konten->get('kontak')->isi ?? '-' }}</p>
            <h3 style="margin-top:24px">Bagaimana pesan dibalas?</h3>
            <p class="muted">Pemilik menghubungi Anda melalui email atau nomor WhatsApp yang dicantumkan.</p>
        </aside>

        <form class="card" method="POST" action="{{ route('publik.hubungi.store') }}">
            @csrf
            <div class="grid g2" style="gap:0 16px">
                <label>Nama Lengkap*<input name="nama" value="{{ old('nama') }}" maxlength="120" required></label>
                <label>Asal Instansi / Kampus<input name="instansi" value="{{ old('instansi') }}" maxlength="150" placeholder="Opsional"></label>
                <label>Email atau No. WhatsApp*<input name="kontak" value="{{ old('kontak') }}" maxlength="120" required></label>
                <label>Keperluan*
                    <select name="keperluan" required>
                        <option value="">Pilih keperluan</option>
                        @foreach ($keperluan as $k)
                            <option value="{{ $k }}" @selected(old('keperluan') === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <label>Isi Pesan*<textarea name="isi" rows="5" minlength="10" maxlength="2000" required>{{ old('isi') }}</textarea></label>
            <button class="btn btn-dark" style="width:100%">Kirim Pesan →</button>
        </form>
    </div>
</section>
@endsection
