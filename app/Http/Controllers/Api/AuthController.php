<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Otp;
use App\Trait\ApiResponse;
use App\Models\User;
use App\Trait\OTPGenerate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    use ApiResponse, OTPGenerate;
    //
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth:api', ['except' => ['login', "register"]]);
    }


    public function register(Request $request)
    {
        $validationInput = Validator::make($request->all(), [
            "name"          => ["required", "min:6", "unique:users,name"],
            "email"         => ["required", "email", "unique:users,email"],
            "phone"         => ["required", "regex:/^(010|011|012|015)[0-9]{8}$/", "digits:11", "unique:users,phone"],
            "password"      => ["required", "min:8", "string", "confirmed"],
        ], [
            "phone.required" => "Phone number is required.",
            "phone.regex" => "Phone number must start with 010, 011, 012, or 015 and be 11 digits."
        ]);

        if ($validationInput->fails()) {
            return response()->json(["msg"=> $validationInput->errors()], 400);
        }

        $validatedData = $validationInput->validated();

        $user = User::create([
            "name"      => $validatedData["name"],
            "email"     => $validatedData["email"],
            "phone"     => $validatedData["phone"],
            "password"  => Hash::make($validatedData["password"]),

        ]);

        if ($user) {

            $otp = $this->otpGenerate($user);
            return response()->json(["msg"=>"User Successfully Created And Send Code Verified Account"], 200);
        }


        return response()->json(["msg"=>"Failed Create User"], 400);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login()
    {

        $user=User::where("email", request()->email)->first();

        if (!is_null($user) && is_null($user->email_verified_at)){

            $otp = $this->otpGenerate($user);
            return response()->json(["msg"=>"Email Not Verified We Send OTP Code On Email"],400);

        }

        $credentials = request(['email', 'password']);

        if (! $token = Auth::attempt($credentials)) {
            return response()->json(["msg"=>"Please Enter Correct Email And Password"], 400);
        }

        return $this->respondWithToken($token);

    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function profile()
    {

        return response()->json(new UserResource(Auth::user()), 200);

    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {

        Auth::logout();
        return response()->json(["msg"=>"Successfully Logout!!"],200);

    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
//    public function refresh()
//    {
//        return $this->respondWithToken(Auth::refresh());
//    }

    /**
        Verified Email
     */
    public function  verified_email(Request $request)
    {
        $validationInput=Validator::make($request->all(),
            [
                "otp"=> ["required", 'exists:otps,otp'],
            ],
            [
                'otp.exists'=>"Please Enter Correct OTP Code"
            ]
        );

        if($validationInput->fails()){

            return  response()->json(["msg"=>$validationInput->errors()], 400);

        }

        $otp=Otp::where("otp", $request->otp)->first();

        if(!is_null($otp)){

            $user=User::where("email", $otp->user_email)->first();

        }

        if($otp->expired_at < now()){

            $otp=$this->otpGenerate($user);
            return  response()->json(["msg"=>"OTP Code Is Expired And We Send Another Code"], 400);
        }

        $user->email_verified_at=now();

        $user->save();

        return response()->json(["msg"=>"Your Email Is Verified Go To Login"],200);

    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
         return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60
        ]);
    }
}
