<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Spatie\FlareClient\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class EmailVerificationController extends Controller
{
    //
    public function show(Request $request)
    {
        if($request->user()->hasVerifiedEmail()){
            return redirect()->intended(route('dashboard', absolute: false));
        };

        return view('auth.verify-email');
    }
    public function verify(EmailVerificationRequest $request){
    $request->fulfill();
    return redirect()->intended(route('dashboard', absolute: false));

    }
    public function resend(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('message', 'Verification link sent!');

    }
}
