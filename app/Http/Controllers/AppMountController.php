<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppMountController extends Controller
{
    public function __invoke()
    {
        return view('layout.app');
    }


}
