<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordResetRequest;
use Illuminate\Http\Request;

class PasswordResetController extends Controller
{
    //
    public function showForgetPasswordForm()
    {
        return view('auth.forget-password');
    }
    public function sendResetLinkEmail(PasswordResetRequest $request)
    {
        
        $email = $request->string('email');
        $status = \Password::sendResetLink(
            ['email' => $email]
        );
        return $status === \Password::RESET_LINK_SENT
                    ? back()->with(['status' => __($status)])
                    : back()->withErrors(['email' => __($status)]);
    }
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }
    public function reset(Request $request)
    {        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);
        $status = \Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => bcrypt($password)
                ])->save();
                event(new PasswordReset($user));
                $user->setRememberToken(\Str::random(60));
            }
        );
        return $status === \Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('status', __($status))
                    : back()->withErrors(['email' => [__($status)]]);
    }
    public function showPasswordResetForm(#[SensitiveParameter] string $token , Request $request){

        
        
        return view('auth.reset-password' , [
            'token' => $token,
            'email' => $request->string('email')
        ]);
    }
}
