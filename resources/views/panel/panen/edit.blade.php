@extends('layouts.panel')
@section('title', 'Ubah Panen')
@section('content')
<form class="card" method="POST" action="{{ route('panel.panen.update', $item) }}">
    @method('PUT')
    @include('panel.panen._form')
</form>
@endsection
