<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\borrow_record;
use App\Models\User;
use Illuminate\Http\Request;

class BorrowRecordController extends Controller
{
    public function index()
    {
        $borrow = borrow_record::all();
        return view('borrowrecord.index', compact('borrow'));
    }

    public function create()
    {
        $books = Book::all();
        $users = User::all();
        return view('borrowrecord.create', compact('books', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists|users,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        borrow_record::create($request->all());

        return redirect()->route('borrowrecord.index')
            ->with('success', 'Borrow record created successfully.');
    }
}
