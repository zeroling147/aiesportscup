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
    public function handleSocialCallback($provider )
    {
        $providerUser = Socialite::driver($provider)->user();
        $user = User::where('email',$providerUser->getEmail())->first();
        if (empty($user)) {
            $imageContent = file_get_contents($providerUser->getAvatar());
            $uploadPath = public_path('uploads/profile_image/');

            // Ensure the directory exists
            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0777, true, true);
            }

            // 5. Generate unique filename
            $imageName = uniqid() . '.jpg';
            $imagePath = $uploadPath . $imageName;

            file_put_contents($imagePath, $imageContent);
            $full_name = $providerUser->getName();
            $username = explode('@', $providerUser->getEmail())[0];
            $name_parts = explode(' ', $full_name);
            $first_name = $name_parts[0];
            $last_name = end($name_parts);
            $password =  rand(10000,99999).time();
            $user = New User;
            $user->first_name = $first_name;
            $user->last_name = $last_name;
            $user->email = $providerUser->getEmail();
            $user->password=$password;
            $user->provider=$provider;
            $user->email_verified_at =now();
            $user->username = $username;
            $user->device_model = '';
            $user->device_id = '';
            $user->image = 'uploads/profile_image/' . $imageName;
            $user->user_type = 0;
            $user->save();
        }

        if(empty($user->email_verified_at))
        {
            $user->email_verified_at =now();
            $user->update();
        }
        Auth::login($user);
        if ($user->roles()->exists()) {
            session()->flash('message', 'Welcome Back '.$user->username);
            return redirect()->route('admin.dashboard.index');
        }
        else{
            // session()->flash('success', 'Welcome Back '.$user->username);
            return redirect()->route('dashboard.index');
        }

    }
}
