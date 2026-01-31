<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        if ($request->isMethod('GET')) {
            return view('login');
        }

        $credentials = $request->validate([
            'phone' => 'required|string|min:10|max:15|exists:users,phone',
            'password' => 'required|string',
        ]);
        
        if(!Auth::attempt($credentials, true)) {
            return redirect()->back()->with('error', "Incorrect password!");
        }

        return redirect()->route('home');       
    }
}
