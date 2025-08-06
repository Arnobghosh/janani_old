<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;


class UserController extends Controller
{

    public function changepassword()
    {
        return view('admin.changepassword');
    }

    public function updateuserpassword(Request $request)
    {
        $request->validate([
            'old_password'      => 'required',
            'password'          => 'required',
            'confirm_password'  => 'required|same:password',
        ]);

         // Get the currently authenticated user
        $user = Auth::user();
        // Check if the old password matches the current password
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'The old password does not match our records.']);
        }

        // Update the user's password
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password updated successfully!');
    }

}
