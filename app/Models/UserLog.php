<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLog extends Model
{
    use HasFactory;

    // Database ထဲ တိုက်ရိုက်ထည့်သွင်းခွင့်ပြုမယ့် Column များ
    protected $fillable = [
        'user_id',
        'action',
        'action_details',
        'ip_address',
        'user_agent'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
