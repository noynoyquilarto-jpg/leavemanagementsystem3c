<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    public function welcome(){
        return view('staticpages/welcome');
    }    
        public function features(){
        return view('staticpages/features');
    }    
        public function testemonials(){
        return view('staticpages/testemonials');  
    }
    public function contact(){
        return view('staticpages/contact');  
    }            
}
