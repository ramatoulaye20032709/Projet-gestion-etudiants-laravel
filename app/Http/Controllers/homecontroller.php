<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;




class homecontroller extends Controllerclear

{
    //

    public function about(){
        return view('about') ;
    }
}
