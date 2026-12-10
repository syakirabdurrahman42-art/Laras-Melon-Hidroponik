@extends('layouts.panel')
@section('title', 'Tambah Budidaya')
@section('content')
<form class="card" method="POST" action="{{ route('panel.budidaya.store') }}">
    @include('panel.budidaya._form')
</form>
@endsection
