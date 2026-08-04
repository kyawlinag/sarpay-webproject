<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SwaesonPost extends Model
{
    //
    protected $fillable = [
        'title',
        'body',
        'pdf',
        'image',
        'created_date'
    ];

    // ကာလအပိုင်းအခြား သတ်မှတ်ရလွယ်ကူအောင် cast လုပ်ထားခြင်း
    protected $casts = [
        'created_date' => 'datetime',
    ];
}
