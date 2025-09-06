<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    // Show registration form
    public function showForm()
    {
        return view('register');
    }

    // Handle form submission
    public function submitForm(Request $request)
    {
        // Validate
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:registrations,email',
            'password' => 'required|min:6|confirmed'
        ]);

        // Save to database
        $registration = Registration::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Show success page
        return view('success', [
            'name' => $registration->name,
            'email' => $registration->email,
        ]);
    }
}
