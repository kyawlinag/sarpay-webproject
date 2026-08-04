<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhotoNews extends Model
{
    //
    use HasFactory;

    protected $fillable = ['title', 'image_gallery'];

    // DB မှ JSON ကို Array အဖြစ် အလိုအလျောက် ပြောင်းပေးရန်
    protected $casts = [
        'image_gallery' => 'array',
    ];
}
