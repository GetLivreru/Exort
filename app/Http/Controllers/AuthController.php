<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;      // Добавить этот импорт
use Illuminate\Support\Facades\Auth;      // Добавить этот импорт  
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request -> validate([
            'email'=>'required|mail',
            'password'=>'required',
        ]);

        $credentials = $request -> only('email','password');
        $remember = $request -> has('remember');

        if (Auth::attempt($credentials,$remember)){
            $request -> session()-> regenerate();
            return redirect()->intended(route('dashboard'));
        }

        throw ValidatedException::withMessages([
            'email' => ['пашелй нахуй'],
        ]);

    }
    public function showRegisterForm()
    {
        return view('auth.register');
    }
    public function register(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:8',
            'email'=>'required|string|max:25|unique:users',
            'password'=> 'required|int|max:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);
        
        Auth::login($user);

        return redirect()->route('dashboard')->with('success','Хз походу все норм');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success','НАХУЙ ПОШЙЛЁ');
    }
}
