<?php

namespace App\Models;

use App\Models\Author;
use Illuminate\Database\Eloquent\Model;

class book extends Model
{
    protected $guarded = [
        'id',
    ];

    protected $fillable = [
        'author_id',
        'category_id',
        'published_year',
    ];

    public function author(){
        return $this->belongsTo(Author::class);
    }

    public function category() {
        return $this->hasMany(category::class);
    }

    public function borrowRecorded(){
        return $this->hasMany(borrow_record::class);
    }
}
