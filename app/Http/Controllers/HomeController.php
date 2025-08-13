<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class HomeController extends Controller
{
    //
    public function index()
    {
        $dates = DB::table('dates')->get();
        $price = DB::table('prices')->get();
return view('welcome', compact('dates','price'));

    }
}
