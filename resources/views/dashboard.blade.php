@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3">
    @foreach ($cards as $label => $value)
        <div class="col-6 col-md-3">
            <div class="card card-body">
                <small class="text-muted">{{ $label }}</small>
                <h4 class="mb-0">{{ number_format($value, str_contains($label, 'Stock') ? 0 : 2) }}</h4>
            </div>
        </div>
    @endforeach
</div>
@endsection
