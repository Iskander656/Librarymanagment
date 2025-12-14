<form action="{{ route('books.store') }}" method="POST">
    @csrf
    <!-- Book Title -->
    <div class="mb-3">
        <label for="title" class="form-label">Book Title</label>
        <input type="text" class="form-control" id="title" name="title" placeholder="Enter book title">
    </div>

    <!-- Author -->
    <div class="mb-3">
        <label for="author_id" class="form-label">Author</label>
        <select class="form-select" id="author_id" name="author_id">
            <option selected disabled>Select author</option>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}">{{ $author->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Category -->
    <div class="mb-3">
        <label for="category_id" class="form-label">Category</label>
        <select class="form-select" id="category_id" name="category_id">
            <option selected disabled>Select category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Published Year -->
    <div class="mb-3">
        <label for="year" class="form-label">Published Year</label>
        <input type="number" class="form-control" id="year" name="year" placeholder="Enter year">
    </div>

    <!-- Status -->
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
            <option selected>Available</option>
            <option>Borrowed</option>
        </select>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Add Book
    </button>
</form>
