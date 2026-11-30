<?php

namespace App\Http\Controllers;

class SpaController extends Controller
{
    /**
     * Serve the React SPA shell.
     */
    public function __invoke()
    {
        return view('spa');
    }
}
