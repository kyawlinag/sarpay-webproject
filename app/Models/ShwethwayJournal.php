<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShwethwayJournal extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'reference',
        'image',
        'pdf',
        'created_date'
    ];
}
