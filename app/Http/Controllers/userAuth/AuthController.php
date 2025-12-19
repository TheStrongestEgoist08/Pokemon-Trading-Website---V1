<?php

namespace App\Http\Controllers\userAuth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    # Show Registration Form
    public function showRegisterForm() {
        return view("userAuth.register");
    }

    # Register New User
    public function register(Request $request) {

        $validatedData = $request->validate([
            'first_name' => ['required', 'string', 'min:2', 'max:50', 'regex:/^[a-zA-Z]+(?:\s[a-zA-Z]+)*$/'],
            'last_name' => ['required', 'string', 'min:2', 'max:50', 'regex:/^[a-zA-Z]+(?:\s[a-zA-Z]+)*$/'],
            'age' => ['required', 'integer', 'min:18', 'max:120'],
            'email' => ['required', 'string', 'min:10','max:255', 'unique:users', 'email'],
            'username' => ['required', 'string', 'min:8', 'max:25', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'max:50', 'confirmed'],
            'avatar' => ['nullable', 'string', 'min: 8','max:2048'],
        ]);

        $avatarPath = null;

        $user = User::create([
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'age' => $validatedData['age'],
            'email' => $validatedData['email'],
            'username' => $validatedData['username'],
            'password' => Hash::make($validatedData['password']),
            'avatar' => $avatarPath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Auth::login($user);

        return redirect()->route('home');
    }

    // login
    public function showLoginForm() {
        return view("userAuth.login");
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'min:10', 'max:255', 'email'],
            'password' => ['required'],
        ]);

        if(Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            return redirect()->intended('home');
        }

        return redirect()->back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
