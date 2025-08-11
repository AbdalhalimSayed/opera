<?php

namespace App\Trait;

use App\Events\CreateOTPEvent;
use App\Models\Otp;
use App\Models\User;

trait OTPGenerate
{
    //

    public function otpGenerate(User $user)
    {
        Otp::where('user_email' , $user->email)->delete();
        do {
            $otpCode = rand(1000, 9999);
        } while (Otp::where("otp", $otpCode)->where("expired_at", ">", now())->exists());
        $otp = Otp::create([
            "otp" => $otpCode,
            "expired_at" => now()->addMinutes(10),
            "user_email" => $user->email,
        ]);
        event(new CreateOTPEvent($otp));
        Otp::where("expired_at", "<", now())->delete();
        return $otp;
    }
}
