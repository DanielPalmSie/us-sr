<?php

namespace App\Http\Controllers\Vue;

use App\Http\Controllers\Controller;

use App\Models\Language;
use App\Repositories\CountryRepository;
use App\Repositories\LocalizerRepository;

class VueApp extends Controller
{
    /*
        Common Injected data can be found in /app/Providers/AppServiceProvider 
    */
    public function index(){
        return view('VueApp.index');
    }

    /* Add here handlers for different routes */
    // public function battleOfSlots($uri){
    //     return view('VueApp.index' );
    // }
}
