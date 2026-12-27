@extends('layouts.app')
@section('title', $title)
@section('content')
<form class="d-flex flex-wrap gap-2 mb-3 d-print-none">
    @if ($type === 'daily')
        <input type="date" name="from" value="{{ $from }}" class="form-control w-auto">
        <input type="date" name="to" value="{{ $to }}" class="form-control w-auto">
        <button class="btn btn-dark">Show</button>
    @endif
    <button name="csv" value="1" class="btn btn-outline-success">Download CSV</button>
    <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button>
</form>
<div class="table-responsive bg-white">
    <table class="table table-bordered">
        <tr> @foreach ($cols as $head) <th>{{ $head }}</th> @endforeach </tr>
        @forelse ($rows as $row)
            <tr> @foreach (array_keys($cols) as $key) <td>{{ $row->$key }}</td> @endforeach </tr>
        @empty
            <tr><td colspan="{{ count($cols) }}" class="text-center">No data</td></tr>
        @endforelse
    </table>
</div>
@endsection
