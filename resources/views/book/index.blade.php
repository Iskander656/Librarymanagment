@extends('layouts.app')

@section('content')
<div class="container my-5">

    <!-- Page header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Books</h2>

        <!-- Create button -->
        <a href="#" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add Book
        </a>
    </div>

    <!-- Books table -->
    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- Example static rows -->
                    <tr>
                        <td>1</td>
                        <td>1984</td>
                        <td>George Orwell</td>
                        <td>Dystopian</td>
                        <td>1949</td>
                        <td>
                            <span class="badge bg-success">Available</span>
                        </td>
                        <td class="text-end">
                            <a href="#" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="#" class="btn btn-sm btn-outline-warning">Edit</a>
                            <a href="#" class="btn btn-sm btn-outline-danger">Delete</a>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>The Alchemist</td>
                        <td>Paulo Coelho</td>
                        <td>Philosophy</td>
                        <td>1988</td>
                        <td>
                            <span class="badge bg-danger">Borrowed</span>
                        </td>
                        <td class="text-end">
                            <a href="#" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="#" class="btn btn-sm btn-outline-warning">Edit</a>
                            <a href="#" class="btn btn-sm btn-outline-danger">Delete</a>
                        </td>
                    </tr>

                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection