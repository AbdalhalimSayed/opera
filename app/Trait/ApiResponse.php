<?php

namespace App\Trait;

trait ApiResponse
{
    //
    public function apiResponse($data, $msg = null, $status = 200)
    {
        $array = [
            "data" => $data,
            "msg" => $msg,
            "status" => $status
        ];
        return response($array);
    }
}
