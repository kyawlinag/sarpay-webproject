<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pyantan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'reference',
        'image',
        'pdf',
        'created_date'
    ];
}
