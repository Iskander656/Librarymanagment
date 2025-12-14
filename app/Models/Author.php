<?php

namespace App\Models;

use App\Models\book;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $guarded = [
        'id',
    ];

    protected $fillable = [
        'name',
        'bio',
    ];

    public function books(){
        return $this->hasMany(book::class);
    }
}
