<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
class LoginController extends Controller
{

    // show page function //
    public  function  showpage(){

   return view('auth.login');
    }


    // Handle login from Submission //

    public function login(REQUEST $request ){

   $admin = $request->only('email' , 'password');

   if(Auth::attempt($admin)){

      return redirect()->intended('/admin/dashboard');
   }

   return back()->withErrors(['emails' => 'Invalid credentials' ]);
 
    }

    public  function logout(REQUEST $request){

        Auth::logout();
       $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
