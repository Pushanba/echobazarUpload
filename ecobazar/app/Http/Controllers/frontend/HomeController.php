<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
   function Homepage(){
   return view('frontend.index');
   }
   function about(){
    return view('frontend.about');
   }
}
