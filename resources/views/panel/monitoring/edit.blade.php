@extends('layouts.panel')
@section('title', 'Ubah Monitoring')
@section('content')
<form class="card" method="POST" action="{{ route('panel.monitoring.update', $item) }}">
    @method('PUT')
    @include('panel.monitoring._form')
</form>
@endsection
