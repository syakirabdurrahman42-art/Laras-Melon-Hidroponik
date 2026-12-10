@extends('layouts.panel')
@section('title', 'Catat Monitoring')
@section('content')
<form class="card" method="POST" action="{{ route('panel.monitoring.store') }}">
    @include('panel.monitoring._form')
</form>
@endsection
