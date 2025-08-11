<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    //
    protected $fillable = [
        "otp",
        "expired_at",
        "user_email"
    ];

    public function user()
    {
        return $this->belongsTo(User::class,"user_email" ,"email");
    }
}
