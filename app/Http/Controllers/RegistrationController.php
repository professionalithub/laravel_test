<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Hash;

class RegistrationController extends Controller
{
    
    function registration (Request $request) {
        try {
            // Validate the form data
            $request->validate([
                'username' => 'required|min:3|max:20|string',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'
            ]);

            $data = $request->all();
            $user = User::create($data);
                

            // If validation passes, return success response
            return back()->withSuccess('You have registered successfully!');
        } catch (Exception $e) {
            return back()->with('error', 'Operation failed: ' . $e->getMessage());
        }
    }
}
