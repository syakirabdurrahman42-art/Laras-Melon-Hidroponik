@extends('layouts.panel')
@section('title', 'Ubah Budidaya')
@section('content')
<form class="card" method="POST" action="{{ route('panel.budidaya.update', $item) }}">
    @method('PUT')
    @include('panel.budidaya._form')
</form>
@endsection
