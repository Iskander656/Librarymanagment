@extends('layouts.app')

@section('content')
    <div class="container my-5">

        <!-- Page header -->
        <div class="mb-4">
            <h2 class="fw-bold">Add New Category</h2>
            <p class="text-muted">Fill out the form to add a new category to the library.</p>
        </div>

        <!-- Add Category Form -->
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <!-- Category Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            placeholder="Enter category name">
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"
                            placeholder="Short description of category"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Add Category
                    </button>

                </form>
            </div>
        </div>

    </div>
@endsection
