<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

class JWTVerify
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user=JWTAuth::ParseToken()->authenticate();
        }catch (JWTException $th){
            return response()->json(["msg"=>"User Not Found"], 402);
        }catch(TokenExpiredException $th) {
            return response()->json(["msg" => "The Token Is Unavilable"], 402);

        }catch (TokenInvalidException $th){
            return response()->json(["msg" => "The Token Is Invalid"], 402);

        }
        return $next($request);
    }
}
