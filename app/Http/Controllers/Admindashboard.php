<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Admindashboard extends Controller
{
    public function admin(){

        return view('admin.dashboard');
    }
}
