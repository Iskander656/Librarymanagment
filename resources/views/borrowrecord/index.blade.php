@extends('layouts.app')

@section('content')
    <div class="container my-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Borrow Records</h2>
            <a href="{{ route('borrow-records.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add Borrow Record
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Book</th>
                            <th>User</th>
                            <th>Borrowed At</th>
                            <th>Due At</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($borrow as $record)
                            <tr>
                                <td>{{ $record->id }}</td>
                                <td>{{ $record->book->title }}</td>
                                <td>{{ $record->user->name }}</td>
                                <td>{{ $record->borrowed_at }}</td>
                                <td>{{ $record->due_at }}</td>
                                <td>
                                    @if ($record->due_at < now() && $record->status == 'Borrowed')
                                        <span class="badge bg-danger">Overdue</span>
                                    @else
                                        <span class="badge bg-success">Active</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('borrow-records.show', $record->id) }}"
                                        class="btn btn-sm btn-outline-secondary">View</a>
                                    <a href="{{ route('borrow-records.edit', $record->id) }}"
                                        class="btn btn-sm btn-outline-warning">Edit</a>
                                    <form action="{{ route('borrow-records.destroy', $record->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
