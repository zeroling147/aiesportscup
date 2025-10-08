<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\WelcomeMail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:6'],
            'terms' => ['required', 'accepted'],
        ], [
            'terms.required' => 'You must agree to the Terms of Service and Privacy Policy',
            'terms.accepted' => 'You must agree to the Terms of Service and Privacy Policy',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Check if email verification is required based on site settings
        $verifyNewUser = getvalue('verify_new_user');
        
        if ($verifyNewUser == 1) {
            // Generate verification code
            $code = mt_rand(100000, 999999);
            $expire = now()->addMinutes(env('OTP_VISIBILITY_TIME') ?? 3);
            
            $user->remember_token = $code;
            $user->email_verified_at = null; // Set to null until verified
            $user->save();

            // Send welcome email with verification code
            $data = [
                'code' => $code,
                'name' => $request->first_name . ' ' . $request->last_name,
            ];

            if (env('MAIL_USERNAME')) {
                if (env('QUEUE_MAIL')) {
                    Mail::to($request->email)->queue(new WelcomeMail($data));
                } else {
                    Mail::to($request->email)->send(new WelcomeMail($data));
                }
            }
            
            session()->flash('message', 'Welcome ' . $user->username . '! Please check your email for verification.');
        } else {
            // No verification required, set as verified
            $user->email_verified_at = now();
            $user->save();
            
            session()->flash('message', 'Welcome ' . $user->username . '! Your account has been created successfully.');
        }

        event(new Registered($user));

        Auth::login($user);
        
        if ($user->roles()->exists()) {
            return redirect()->route('admin.dashboard.index');
        } else {
            return redirect()->route('dashboard.index');
        }
    }
}