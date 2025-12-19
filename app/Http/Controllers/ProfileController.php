<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Show the user profile page
     */
    public function show()
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Please login to view your profile.');
        }

        $user = User::find(session('user_id'));
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found. Please login again.');
        }

        return view('profile.show', compact('user'));
    }

    /**
     * Update user profile information
     */
    public function update(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Please login to update your profile.');
        }

        $user = User::find(session('user_id'));
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found. Please login again.');
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->user_id . ',user_id',
            'email' => 'nullable|email|max:255|unique:users,email,' . $user->user_id . ',user_id',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        $user->update([
            'full_name' => $request->full_name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }

    /**
     * Update user password
     */
    public function updatePassword(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Please login to update your password.');
        }

        $user = User::find(session('user_id'));
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found. Please login again.');
        }

        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.'])->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile.show')->with('success', 'Password updated successfully!');
    }
}
