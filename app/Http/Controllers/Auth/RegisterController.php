<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        if ($request->has('register_user')) {
            return $this->registerUser($request);
        }
        
        if ($request->has('register_business')) {
            return $this->registerBusiness($request);
        }
        
        return back()->with('error', 'Invalid registration type. Please select Customer or Business registration.');
    }

    protected function registerUser(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => ['required', 'confirmed', Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols()],
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        User::create([
            'full_name' => $request->full_name,
            'username' => $request->username,
            'email' => $request->username,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => $request->password, // Will be hashed automatically by model cast
        ]);

        return redirect()->route('login')->with('success', 'Customer registered successfully!');
    }

    protected function registerBusiness(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'email' => 'required|email|unique:business,email',
            'password' => ['required', 'confirmed', Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols()],
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        Business::create([
            'business_name' => $request->business_name,
            'owner_name' => $request->owner_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => $request->password, // Will be hashed automatically by model cast
            'status' => 'pending',
        ]);

        return redirect()->route('login')->with('success', 'Business registered successfully! Waiting for admin approval.');
    }
}


