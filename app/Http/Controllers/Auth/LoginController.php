<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Business;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,business,user',
        ]);

        $email = $request->email;
        $password = $request->password;
        $role = $request->role;

        if ($role === 'admin') {
            $admin = Admin::where('email', $email)->first();
            
            if ($admin && Hash::check($password, $admin->password)) {
                session(['admin_id' => $admin->admin_id, 'role' => 'admin']);
                return redirect()->route('admin.dashboard');
            }
            
            return back()->withErrors(['email' => 'Invalid admin credentials.'])->withInput();
        }

        if ($role === 'business') {
            $business = Business::where('email', $email)
                ->where('status', 'approved')
                ->first();
            
            if ($business && Hash::check($password, $business->password)) {
                session(['business_id' => $business->business_id, 'role' => 'business']);
                return redirect()->route('business.dashboard');
            }
            
            return back()->withErrors(['email' => 'Business account not found or not approved.'])->withInput();
        }

        if ($role === 'user') {
            $user = User::where('email', $email)->first();
            
            if ($user && Hash::check($password, $user->password)) {
                session(['user_id' => $user->user_id, 'role' => 'user']);
                return redirect()->route('home');
            }
            
            return back()->withErrors(['email' => 'Invalid user credentials.'])->withInput();
        }

        return back()->withErrors(['email' => 'Invalid role selected.'])->withInput();
    }

    public function logout()
    {
        session()->forget(['admin_id', 'business_id', 'user_id', 'role']);
        return redirect()->route('home');
    }
}


