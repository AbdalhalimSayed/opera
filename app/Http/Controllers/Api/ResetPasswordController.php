<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Models\User;
use App\Trait\ApiResponse;
use App\Trait\OTPRestPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;

class ResetPasswordController extends Controller
{
    //
    use ApiResponse,OTPRestPassword;
    /**
    Reset Password
     */
    public function reset_password(Request $request)
    {
        $validationInput=Validator::make($request->all(),
            [
                "email"=>['required', 'email', 'exists:users,email'],
            ],
        );

        if ($validationInput->fails()){
            return response()->json(["msg"=>$validationInput->errors()], 422);
        }
        $user=User::where("email", $request->email)->first();
        $otp=$this->OTPPassword($user);
        if($otp){
            return response()->json(["msg"=>"Check Your Email We Send OTP Code"],200);
        }
    }

    /**
    Receive Code OTP To Change Password
     */


    /**
    Update Password
     */
    public function change_password(Request $request)
    {
        $validationInput=Validator::make($request->all(),
            [
                "email"     => ["required", "email", "exists:users,email"],
                "otp"       => ["required", 'max:4', 'exists:otps,otp'],
                "password"  => ["required", "min:8", 'string', "confirmed"],
            ]
        );
        if($validationInput->fails()){
            return  response()->json(["msg"=> $validationInput->errors()], 400);
        }
        $user=User::where("email" ,$request->email)->first();

        $otpCode=Otp::where("user_email" ,$user->email)
            ->where("otp", $request->otp)
            ->where("expired_at", ">", now())
            ->first();

        if (!$otpCode){
            return  response()->json(["msg"=> "Invalid Or Expire OTP Code"], 400);
        }
        $user->update([
            "password" => Hash::make($request->password),
        ]);
        $otpCode->delete();

        return response()->json(["msg"=> "Password Rest Successfully !!"], 200);
    }
}
