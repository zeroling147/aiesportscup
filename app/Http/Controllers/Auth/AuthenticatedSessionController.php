<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\File;
use Laravel\Socialite\Facades\Socialite;


class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();
        $user=  Auth::user();
        if ($user->roles()->exists()) {
            session()->flash('message', 'Welcome Back '.$user->username);
            return redirect()->route('admin.dashboard.index');
        }
        else{
            // session()->flash('success', 'Welcome Back '.$user->username);
            return redirect()->route('dashboard.index');
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
    public function redirectToGoogle(Request $request)
    {
        return Socialite::driver('google')->redirect();
    }
    
    public function handleGoogleCallback(Request $request)
    {
        try {
            $providerUser = Socialite::driver('google')->user();
            $user = User::where('email', $providerUser->getEmail())->first();
            
            if (empty($user)) {
                // Download and save user avatar
                $imageContent = file_get_contents($providerUser->getAvatar());
                $uploadPath = public_path('uploads/profile_image/');

                // Ensure the directory exists
                if (!File::exists($uploadPath)) {
                    File::makeDirectory($uploadPath, 0777, true, true);
                }

                // Generate unique filename
                $imageName = uniqid() . '.jpg';
                $imagePath = $uploadPath . $imageName;
                file_put_contents($imagePath, $imageContent);

                // Parse user name
                $full_name = $providerUser->getName();
                $username = explode('@', $providerUser->getEmail())[0];
                $name_parts = explode(' ', $full_name);
                $first_name = $name_parts[0];
                $last_name = count($name_parts) > 1 ? end($name_parts) : '';

                // Create new user
                $user = User::create([
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'name' => $full_name,
                    'email' => $providerUser->getEmail(),
                    'google_id' => $providerUser->getId(),
                    'avatar' => 'uploads/profile_image/' . $imageName,
                    'password' => bcrypt(rand(10000, 99999) . time()),
                    'email_verified_at' => now(),
                    'username' => $username,
                    'device_model' => '',
                    'device_id' => '',
                    'image' => 'uploads/profile_image/' . $imageName,
                    'user_type' => 0,
                ]);
            } else {
                // Update existing user's Google ID if not set
                if (empty($user->google_id)) {
                    $user->google_id = $providerUser->getId();
                }
                
                // Verify email if not verified
                if (empty($user->email_verified_at)) {
                    $user->email_verified_at = now();
                }
                
                $user->save();
            }

            Auth::login($user);
            
            if ($user->roles()->exists()) {
                session()->flash('message', 'Welcome Back ' . $user->username);
                return redirect()->route('admin.dashboard.index');
            } else {
                session()->flash('success', 'Welcome Back ' . $user->username);
                return redirect()->route('dashboard.index');
            }
            
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Google登录失败，请重试。');
        }
    }
}
