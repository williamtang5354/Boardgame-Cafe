<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Show the login form
    public function show()
    {
        return view('login');
    }

    // Handle login form submission
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Find member by email
        $member = Member::where('email', $request->email)->first();

        // Check password against hashed value in DB
        if ($member && password_verify($request->password, $member->password)) {
            session(['member_id' => $member->id, 'member_name' => $member->first_name]);
            return redirect('/reserve');
        }

        // Login failed — redirect to themed failure page
        return redirect('/login-failed');
    }

    // Show the themed login failed page
    public function failed()
    {
        return view('login-failed');
    }

    // Log the member out
    public function logout()
    {
        session()->forget(['member_id', 'member_name']);
        return redirect('/');
    }
}
