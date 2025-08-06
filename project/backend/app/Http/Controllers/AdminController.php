<?php

namespace App\Http\Controllers;

use App\Mail\VerificationCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;


class AdminController extends Controller
{
    public function AdminLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function AdminLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Authentication passed...
            $user = Auth::user();
            $verificationCode = rand(100000, 999999);
            
            session(['verification_code' => $verificationCode , 'user_id' => $user->id]);
            Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));

            Auth::logout(); // Log out the user after generating the code
            // Here you can send the verification code to the user's email
            // For example, using a mail service or notification system
            // Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));
            // Redirect to a custom verification form
            
            return redirect()->route('custom.verification.form')->with('status', 'Verification code sent to your email.');
        }

        return redirect()->back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);

    } 



    public function ShowVerification()
    {
        return view('auth.verify');
    }

    public function VerificationVerify(Request $request){

    	$request->validate(['code' => 'required|numeric']);
        
    
    	if ($request->code == session('verification_code')) {
    		Auth::loginUsingId(session('user_id'));

    		session()->forget(['verification_code','user_id']);
           
    		return redirect()->intended('/dashboard');
    	}

        // If the verification code is incorrect, redirect back with an error message
        // You can also redirect to a different route or show an error message
        // return redirect()->back()->withErrors(['code' => 'Invalid Verification Code']);  

    	return back()->withErrors(['code' => 'Invalid Verification Code']);

}

}
