@extends('layouts.app')

@section('content')
    <div class="container my-5">

        <!-- Page header -->
        <div class="mb-4">
            <h2 class="fw-bold">Add New Author</h2>
            <p class="text-muted">Fill out the form to add a new author to the library.</p>
        </div>

        <!-- Add Author Form -->
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('authors.store') }}" method="POST">
                    @csrf

                    <!-- Author Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Author Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            placeholder="Enter author name">
                    </div>

                    <!-- Bio -->
                    <div class="mb-3">
                        <label for="bio" class="form-label">Biography</label>
                        <textarea class="form-control" id="bio" name="bio" rows="4" placeholder="Short biography"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Add Author
                    </button>

                </form>
            </div>
        </div>

    </div>
@endsection
