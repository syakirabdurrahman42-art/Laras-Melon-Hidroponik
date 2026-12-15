@props(['action', 'pesan' => 'Yakin ingin menghapus data ini?'])
{{-- Konfirmasi hapus tanpa JavaScript: tombol "Hapus" membuka kotak konfirmasi (HTML <details>). --}}
<details class="hapus">
    <summary class="btn btn-sm btn-danger">Hapus</summary>
    <form class="hapus-kotak" method="POST" action="{{ $action }}">
        @csrf @method('DELETE')
        <p>{{ $pesan }}</p>
        <button class="btn btn-sm btn-danger">Ya, hapus</button>
    </form>
</details>
