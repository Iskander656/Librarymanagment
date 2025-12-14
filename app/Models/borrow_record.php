<?php

namespace App\Models;

use App\Models\Book;
use Illuminate\Database\Eloquent\Model;

class borrow_record extends Model
{
    protected $guarded = [
        'id',
    ];

    protected $fillable = [
        'book_id',
        'borrower_name',
        'borrowed_at',
        'returned_at',
    ];

    public function book(){
        return $this->belongsTo(Book::class);
    }
}
