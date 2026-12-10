@extends('layouts.panel')
@section('title', 'Ubah Akun')
@section('content')
<form class="card" method="POST" action="{{ route('admin.akun.update', $item) }}">
    @method('PUT')
    @include('admin.akun._form')
</form>
@endsection
