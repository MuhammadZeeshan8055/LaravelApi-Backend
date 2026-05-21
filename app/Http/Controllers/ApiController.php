<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiController extends Controller
{
    protected function successResponse($data, $status = 200, $message = 'success')
    {
        return response()->json([
            'message' => $message,
            'data' => $data
        ], $status);
    }

    protected function errorMessage($message = 'error', $status = 404){
        return response()->json([
            'message' => $message
        ], $status);
    }
}
