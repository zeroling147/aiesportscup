<?php

namespace App\Http\Controllers\Api\Auth;

use Exception;
use App\Models\User;
use App\Models\Setting;
use App\Mail\WelcomeMail;
use Illuminate\Http\Request;
use App\Mail\ForgotPasswordEmail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\NewAccessToken;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function signUp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'password' => 'required|min:6|max:100',
            'email' => 'required|email|unique:users,email',
        ]);
        if ($validator->fails()) {

            return response()->json(['status'=>400,'message'=>$validator->errors()->first()], 200);
        }
        $code =rand(100000,999999);
        $expire = now()->addMinutes(env('OTP_VISIBILITY_TIME') ?? 3);

        $data = [
            'code' => $code,
            'name' => $request->name,
        ];

        $user = User::where('email', $request->email)->first();
        // Mail::to($request->email)->queue(new WelcomeMail($data));
        // if (env('MAIL_USERNAME')) {
        //     if (env('QUEUE_MAIL')) {
        //         Mail::to($request->email)->queue(new WelcomeMail($data));
        //     } else {
        //         Mail::to($request->email)->send(new WelcomeMail($data));
        //     }
        // } else {
        //     return response()->json([
        //         'message' => __('Mail service is not configured. Please contact your administrator.'),
        //     ], 406);
        // }

        $user = User::updateOrCreate(
            ['email' => $request->email], // Condition to find an existing user
            array_merge(
                $request->except(['password', 'password_confirmation']), // Exclude password_confirmation
                [
                    'remember_token'   => $code,
                    'first_name'       => $request->first_name,
                    'username'         => $request->username,
                    'last_name'        => $request->last_name,
                    'email_verified_at'=> $expire,
                    'device_id'        => $request->device_id,
                    'device_model'     => $request->device_model,
                ],
                // Ensure password is only added if provided
                $request->filled('password') ? ['password' => Hash::make($request->password)] : []
            )
        );
        $user = User::find($user->id);

        return response()->json([
            'status'=>200,
            'message' => 'An otp code has been sent to your email. Please check and confirm.',
            'data' => $user,
        ]);
    }

    public function submitOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|min:4|max:15',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 400,
                'message' => __('User not found'),
            ], );
        }

        if ($user->remember_token == $request->otp) {

            Auth::login($user);
            $token = $user->createToken('createToken')->plainTextToken;
            $user->update([
                'remember_token' => NULL,
                'email_verified_at' => now(),
            ]);

            return response()->json([
                'message' => 'Logged In successfully!',
                'token' => $token,
                'status'=>200
            ]);

        } else {
            return response()->json([
                'message' => __('Invalid otp.'),
                'status'=>400
            ],200);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required',
            'email' => 'required|email',
        ]);

        if (auth()->attempt($request->only('email', 'password'))) {
            $user = auth()->user();

                $user->device_id = $request->device_id;
                $user->device_model=$request->device_model;
                $user->update();
            if($user->email_verified_at==null)
            {
                $code= 123456;
                $user->remember_token = $code;
                $user->device_id = $request->device_id;
                $user->device_model=$request->device_model;
                $user->update();

                $data = [
                    'code' => $code,
                    'name' => $user->name,
                ];
                Mail::to($request->email)->queue(new WelcomeMail($data));
                return response()->json([
                    'status' => '400',
                    'message' => 'Your account is not verified Please verify before login',
                ]);
            }
            $user->device_id = $request->device_id;
            $user->device_model=$request->device_model;
            $user->update();
            $data['token'] =$user->createToken('createToken')->plainTextToken;
            $user['image'] = getMedia($user->image);
            $user['cover'] = getMedia($user->cover);

            $data['user'] = $user;
            ;

            return response()->json([
                'status'=>'200',
                'message' => 'Logged In successfully!',
                'data' => $data,

            ]);
        } else {
            return response()->json([
                'status'=>400,
                'message' => 'Invalid email or password!'
            ], 200);
        }
    }
    public function checkUserName(Request $request)
    {   $username = $request->username;
        $email = $request->email;
        if(empty($username) && empty($email))
        {
            return response()->json([
                'status'=>400,
                'message' => 'User Name or email is required  '
            ]);
        }
        if(!empty($username) && empty($email))
        {
            $userdata = User::where('username',$username)->first();
            if(!empty($userdata)){
                return response()->json([
                    'status'=>400,
                    'message' => 'username already exist '
                ]);
            }
            return response()->json([
                'status'=>200,
                'message' => 'User Name does not exist can use this   '
            ]);
        }
        if(!empty($email) && empty($username))
        {
            $userdata = User::where('email',$email)->first();
            if(!empty($userdata)){
                return response()->json([
                    'status'=>400,
                    'message' => 'Email already exist '
                ]);
            }
            return response()->json([
                'status'=>200,
                'message' => 'EMail does not exist can use this   '
            ]);
        }
        if(!empty($email) && !empty($username))
        {

            return response()->json([
                'status'=>400,
                'message' => 'Please enter email or username'
            ]);
        }
    }

    // protected function setAccessTokenExpiration(NewAccessToken $accessToken)
    // {
    //     $expiration = now()->addMinutes(Config::get('sanctum.expiration'));

    //     DB::table('personal_access_tokens')
    //         ->where('id', $accessToken->accessToken->id)
    //         ->update(['expires_at' => $expiration]);
    // }

    public function signOut(Request $request) : JsonResponse
    {

        if (auth()->user()->tokens()) {
            $user = $request->user();
            $user->device_id = null;
            $user->device_model = null;
            $user->update();
            auth()->user()->tokens()->delete();

            return response()->json([
                'status'=>200,
                'message' => __('Sign out successfully'),
            ]);
        } else {
            return response()->json([
                'status'=>400,
                'message' => __('Unauthorized'),
            ], 200);
        }
    }

    public function refreshToken()
    {
        if (auth()->user()->tokens()) {

            auth()->user()->currentAccessToken()->delete();
            $data['token'] = auth()->user()->createToken('createToken')->plainTextToken;
            return response()->json($data);

        } else {
            return response()->json([
                'message' => __('Unauthorized'),
            ], 401);
        }
    }

    public function resendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'email' => 'required|email',
        ]);
        if ($validator->fails()) {

            return response()->json(['status'=>400,'message'=>$validator->errors()->first()], 200);
        }

        $code = rand(100000,999999);
        // $expire = now()->addMinutes(env('OTP_VISIBILITY_TIME') ?? 3);


        // if (env('MAIL_USERNAME')) {
        //     if (env('QUEUE_MAIL')) {
        //         Mail::to($request->email)->queue(new WelcomeMail($data));
        //     } else {
        //         Mail::to($request->email)->send(new WelcomeMail($data));
        //     }
        // } else {
        //     return response()->json([
        //         'message' => __('Mail service is not configured. Please contact your administrator.'),
        //     ], 406);
        // }

        $user = User::where('email', $request->email)->first();
        if(empty($user))
        {
            return response()->json([
                'status'=>400,
                'message' => 'Email not found',
            ]);
        }
        $user->remember_token = $code;
        $user->update();
        return response()->json([
            'status'=>200,
            'message' => 'An otp code has been sent to your email. Please check and confirm.',
        ]);
    }
    public function reset_password(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $validator = validator()->make($request->all(), [
            'email' => 'required|email'
        ]);
        if ($validator->fails()) {
            $response['message'] = $validator->errors()->first();
            return response()->json([
                'success' => true,
                'error' => $response['message']
            ]);
        }

        $email = $request->email;
        $found_user = User::where('email',$email)->first();
        if(!empty($found_user) || $found_user!=null)
        {
            $randomCode = rand(100000,999999);;
            $found_user->remember_token = $randomCode;

            $found_user->update();
            try {
                Mail::to($email)->send(new ForgotPasswordEmail($found_user, $randomCode));
                return response()->json(['status'=>200,'message' => 'Password reset email sent successfully.'], 200);
            } catch (\Exception $e) {

                return response()->json(['error' => 'Failed to send email. Reason: ' . $e->getMessage()], 500);
            }



        }
        return response()->json([
            'status'=>400,
            'message' =>  "Your Email is not found Please try again with valid email Address"
        ]);

    }
    public function reset_password_verified(Request $request)
    {
        $validator = validator()->make($request->all(), [
            'email'=>'required',
            'reset_code'=>'required',
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            return response()->json([
                'status'=>400,

                'message' => $error
            ]);
        }
        $reset_code = $request->reset_code;
        $email = $request->email;

        $user = User::where(['email'=>$email,'remember_token'=>$reset_code])->first();
        if($user!=null)
        {

            return response()->json([
                'status'=>200,
                'message' => 'Email verified successfully. You can now proceed.
'
            ]);
        }
        return response()->json([
            'status'=>400,
            'message' => 'Your Code is incorrect '
        ]);
    }
    public function changePassword(Request $request)
    {
        $validator = validator()->make($request->all(), [
            'email'=>'required',
            'password'=>'required|min:8|confirmed'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->first();
            return response()->json([
                'status'=>400,

                'message' => $error
            ]);
        }
        $email = $request->email;

        $user = User::where('email',$email)->first();
        if($user!=null)
        {
            $password = $request->password;
            $user->password = Hash::make($password);
            $user->remember_token = null;
            $user->update();
            return response()->json([
                'status'=>200,
                'message' => 'Password Changed Successfully!'
            ]);
        }
        return response()->json([
            'status'=>400,
            'message' => 'Your account not found '
        ]);
    }
    public function socialLogin()
    {
        $providerUser = null;
        $accessToken = request()->get('access_token');
        $provider = request()->get('provider');

        try {
            $providerUser = Socialite::driver($provider)->userFromToken($accessToken);
        } catch (Exception $exception) {
            return response()->json(['status' => 400, 'message' => 'Social login failed'.$exception->getMessage()], 200);
        }
        // print_r($providerUser->);
        // die;
        if ($providerUser) {

            $user = User::where('email',$providerUser->getEmail())->first();
            // checking the user if already exist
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
            $success['token'] =  $user->createToken('MyApp')->plainTextToken;
            $user['image'] = getMedia($user->image);
            $user['cover'] = getMedia($user->cover);

            $success['user'] =  $user;

            return response()->json(['status'=>200,'message'=>'User Logged In Successfully','data'=>$success ],200);

        }
    }
    public function getSiteSettings()
    {
        $settingsArray = Setting::where('flag','public')->get();
        $settings = [];
        foreach ($settingsArray as $setting) {
            $settings[$setting->key] = $setting->value;
        }
        return response()->json(['status' => 200, 'message' => 'fetch Site setting Successfully', 'data' => $settings], 200);
    
    }
}
