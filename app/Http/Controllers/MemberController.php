<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // Show the registration form
    public function show()
    {
        return view('register');
    }

    // Handle registration form submission
    public function store(Request $request)
    {
        // Validate all required fields
        $request->validate([
            'last_name'       => 'required|string|max:255',
            'first_name'      => 'required|string|max:255',
            'mailing_address' => 'required|string|max:255',
            'phone'           => 'required|string|max:20',
            'email'           => 'required|email|unique:members,email',
            'password'        => 'required|min:8',
        ]);

        // Store new member with hashed password
        Member::create([
            'last_name'       => $request->last_name,
            'first_name'      => $request->first_name,
            'mailing_address' => $request->mailing_address,
            'phone'           => $request->phone,
            'email'           => $request->email,
            'password'        => bcrypt($request->password),
        ]);

        return redirect('/login')->with('success', 'Registration successful! Please log in.');
    }
}
