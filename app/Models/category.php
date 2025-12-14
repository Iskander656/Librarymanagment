<?php

namespace App\Models;

use App\Models\book;
use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $guarded = [
        'id',
    ];

    protected $fillable = [
        'name',
    ];

    public function books(){
        return $this->hasMany(book::class);
    }
}
