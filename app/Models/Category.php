<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    //
    // Database ထဲ ထည့်ခွင့်ပြုမယ့် column များကို သတ်မှတ်ခြင်း
    protected $fillable = ['name', 'description'];
}
