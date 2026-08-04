<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PyithuBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_name',
        'author',
        'price',
        'reference',
        'image',
        'created_date'
    ];
}
