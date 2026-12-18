<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthenticateController extends Controller
{
    public function index(){
        return view('smartstock.login');
    }
    public function register(){
        return view('smartstock.register');
    }
    public function authLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|max:50|exists:users,email',
            'password' => 'required|string|max:30|min:4',
        ]);

        $user = User::where('email', $credentials['email'])
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Incorrect username or password!');
        }

        if (!Hash::check($credentials['password'], $user->password)) {
            return redirect()->back()->with('error', 'Incorrect username or password!');
        }

        Auth::login($user);
        $request->session()->regenerateToken();
        return redirect('/smartstock/dashboard')->with('success', 'Logged in successfully!');
    }

    public function createAccount(Request $request){
        return redirect('/login')->with('success','Account created successfully, please login!');
    }
}
