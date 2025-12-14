 <nav class="navbar navbar-expand-lg navbar-dark bg-library-dark shadow-lg sticky-top">
     <div class="container">
         <a class="navbar-brand fw-bold" href="{{ route('home') }}">
             <i class="bi bi-book-half text-library-gold me-2"></i> The Scholars Library
         </a>
         <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
             <span class="navbar-toggler-icon"></span>
         </button>

         <div class="collapse navbar-collapse" id="navbarNav">
             <ul class="navbar-nav ms-auto">
                 <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                 <li class="nav-item"><a class="nav-link" href="{{ route('books.index') }}">Books</a></li>
                 <li class="nav-item"><a class="nav-link" href="{{ route('authors.index') }}">Authors</a></li>
                 <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Categories</a></li>
                 <li class="nav-item"><a class="nav-link" href="{{ route('borrows.index') }}">Borrow Records</a></li>
             </ul>

             <form class="d-flex ms-lg-3">
                 <input class="form-control form-control-sm me-2" type="search" placeholder="Search"
                     aria-label="Search">
                 <button class="btn btn-sm btn-outline-light text-library-gold" type="submit">
                     <i class="bi bi-search"></i>
                 </button>
             </form>
         </div>
     </div>
 </nav>
