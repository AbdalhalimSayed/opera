<?php

namespace App\Trait;

use App\Events\ResetPasswordEvent;
use App\Models\Otp;
use App\Models\User;

trait OTPRestPassword
{
    //
    public  function OTPPassword(User $user)
    {
        Otp::where('user_email' , $user->email)->delete();
        do {
            $otpCode = rand(1000, 9999);
        } while (Otp::where("otp", $otpCode)->where("expired_at", ">", now())->exists());
        $otp = Otp::create([
            "otp" => $otpCode,
            "expired_at" => now()->addMinutes(5),
            "user_email" => $user->email,
        ]);
        event(new ResetPasswordEvent($otp));
        Otp::where("expired_at", "<", now())->delete();
        return $otp;
    }
}
