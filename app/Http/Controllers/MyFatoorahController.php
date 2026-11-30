<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Stub controller to keep legacy payment routes resolvable.
 * Replace with the full MyFatoorah integration package when enabled.
 */
class MyFatoorahController extends Controller
{
    public function __call($method, $parameters)
    {
        return response()->json([
            'result' => false,
            'message' => 'MyFatoorah payment gateway is not configured on this installation.',
        ], 501);
    }

    public function index(Request $request)
    {
        return $this->__call('index', [$request]);
    }
}
