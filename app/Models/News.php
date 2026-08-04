<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'category_id', 'title', 'body', 'feature_image', 'image_gallery'
    ];

    // DB မှ JSON ကို Array အဖြစ် အလိုအလျောက် ပြောင်းပေးရန်
    protected $casts = [
        'image_gallery' => 'array',
    ];

    // Category နှင့် ချိတ်ဆက်ခြင်း
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
