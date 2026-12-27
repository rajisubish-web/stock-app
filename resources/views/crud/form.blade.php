@extends('layouts.app')
@section('title', ($row->exists ? 'Edit ' : 'Add ').$title)
@section('content')
<form method="POST" style="max-width:480px"
      action="{{ $row->exists ? route($route.'.update', $row->id) : route($route.'.store') }}">
    @csrf
    @if ($row->exists) @method('PUT') @endif

    @foreach ($fields as $name => $f)
        @php
            $default = in_array($name, ['sale_date', 'purchase_date', 'payment_date'])
                ? now('Asia/Kolkata')->toDateString()
                : ($name === 'is_active' ? 1 : '');
            $value = old($name, $row->exists ? $row->$name : $default);
        @endphp
        <label class="form-label">{{ $f[0] }}</label>
        @if ($f[1] === 'select')
            <select name="{{ $name }}" class="form-select mb-3">
                @foreach ($f[2] as $key => $label)
                    <option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $label }}</option>
                @endforeach
            </select>
        @else
            <input type="{{ $f[1] }}" name="{{ $name }}" value="{{ $value }}" class="form-control mb-3"
                   @if ($f[1] === 'number') step="any" min="0" @endif>
        @endif
    @endforeach

    <button class="btn btn-dark">Save</button>
    <a href="{{ route($route.'.index') }}" class="btn btn-link">Cancel</a>
</form>
@endsection
