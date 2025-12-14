@extends('layouts.app')

@section('content')
    <div class="container my-5">

        <div class="mb-4">
            <h2 class="fw-bold">Create New Borrow Record</h2>
            <p class="text-muted">Fill out the form to record a borrowed book.</p>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('borrow-records.store') }}" method="POST">
                    @csrf

                    <!-- User -->
                    <div class="mb-3">
                        <label for="user_id" class="form-label">User</label>
                        <select class="form-select" id="user_id" name="user_id">
                            <option selected disabled>Select User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Book -->
                    <div class="mb-3">
                        <label for="book_id" class="form-label">Book</label>
                        <select class="form-select" id="book_id" name="book_id">
                            <option selected disabled>Select Book</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}">{{ $book->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Borrowed Date -->
                    <div class="mb-3">
                        <label for="borrowed_at" class="form-label">Borrowed Date</label>
                        <input type="date" class="form-control" id="borrowed_at" name="borrowed_at">
                    </div>

                    <!-- Due Date -->
                    <div class="mb-3">
                        <label for="due_at" class="form-label">Due Date</label>
                        <input type="date" class="form-control" id="due_at" name="due_at">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Add Borrow Record
                    </button>
                </form>
            </div>
        </div>

    </div>
@endsection
