@extends('layouts.app')
@section('title', $title)
@section('content')
<a href="{{ route($route.'.create') }}" class="btn btn-dark mb-3">+ Add</a>
<div class="table-responsive bg-white">
    <table class="table table-bordered align-middle">
        <tr>
            @foreach (array_keys($columns) as $head) <th>{{ $head }}</th> @endforeach
            <th>Action</th>
        </tr>
        @forelse ($rows as $row)
            <tr>
                @foreach ($columns as $value) <td>{{ $value($row) }}</td> @endforeach
                <td class="text-nowrap">
                    <a href="{{ route($route.'.edit', $row->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form method="POST" action="{{ route($route.'.destroy', $row->id) }}" class="d-inline" onsubmit="return confirm('Delete?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($columns) + 1 }}" class="text-center">No records</td></tr>
        @endforelse
    </table>
</div>
{{ $rows->links('pagination::bootstrap-5') }}
@endsection
