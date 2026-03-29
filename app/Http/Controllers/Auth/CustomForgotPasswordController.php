<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Str;

class CustomForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => trans('User not found.')]);
        }

        // Generate a new password
        $newPassword = Str::random(10);
        $user->password = Hash::make($newPassword);
        $user->save();

        // Send email with new password
        Mail::send('emails.reset_password', ['newPassword' => $newPassword], function ($message) use ($user) {
            $message->to($user->email);
            $message->subject('Your new password');
        });

        return back()->with('status', 'A new password has been sent to your email address.');
    }
}
