@extends('layouts.panel')
@section('title', 'Tambah Panen')
@section('content')
<form class="card" method="POST" action="{{ route('panel.panen.store') }}">
    @include('panel.panen._form')
</form>
@endsection
