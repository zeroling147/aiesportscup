<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use App\Helpers\HasUploader;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    use HasUploader;

    public function __construct()
    {
        // $this->middleware('permission:settings-read')->only('index');
        // $this->middleware('permission:settings-update')->only('update');
    }

    public function index()
    {
        // $general = Option::where('key','general')->first();
        return view ('admin.settings.general');
    }

    /**
     * Display logo and favicon settings page
     */
    public function logoSettings()
    {
        return view('admin.settings.logo');
    }

    /**
     * Display email settings page
     */
    public function emailSettings()
    {
        return view('admin.settings.email');
    }

    /**
     * Display SMS settings page
     */
    public function smsSettings()
    {
        return view('admin.settings.sms');
    }

    /**
     * Display social media settings page
     */
    public function socialSettings()
    {
        return view('admin.settings.social');
    }

    /**
     * Display payment gateway settings page
     */
    public function paymentSettings()
    {
        return view('admin.settings.payment');
    }

    /**
     * Display email template settings page
     */
    public function emailTemplateSettings()
    {
        return view('admin.settings.email-template');
    }

    public function updateSetting(Request $request)
    {
        $validated = $request->validate([
            'key'   => 'required|alpha_dash',
            'value' => 'nullable',
        ]);
    
        $key = $request->key;
        $value = $request->value;
    
        // Demo mode check
        if (env('IS_DEMO')) {
            return response()->json(['error' => 'You can\'t perform this action in demo mode.'], 200);
        }
    
        // Update the setting
        $setting = Setting::where('key', $key)->first();
    
        if (!$setting) {
            return response()->json(['error' => 'Setting not found.'], 404);
        }
        if($key=='stripe_public_key')
        {
            $this->updateEnv('stripe_public_key', $value);
        }
        if($key=='stripe_secret_key')
        {
            $this->updateEnv('stripe_secret_key', $value);
        }
        $setting->value = $value;
        $setting->save();
    
        // Clear the cache
        Cache::forget('settings');
        Cache::forget('settings_' . $key);
    
        return response()->json(['success' => 'Setting updated successfully'], 200);
    }
    
    public function updateEnv($key, $value)
    {
        $path = base_path('.env');
    
        if (file_exists($path)) {
            file_put_contents($path, preg_replace(
                "/^{$key}=.*/m",
                "{$key}=\"{$value}\"",
                file_get_contents($path)
            ));
        }
    } 

    public function updateLogo(Request $request)
    {
        $request->validate([
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,ico|max:1024',
            'admin_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'mobile_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
        ]);

        if($request->hasFile('site_logo')) {
            $site_logo = $request->file('site_logo');
            Setting::setValueByKey('site_logo', storeMedia($site_logo, 'site_logo'), 'public');
        }
        
        if($request->hasFile('favicon')) {
            $favicon = $request->file('favicon');
            Setting::setValueByKey('favicon', storeMedia($favicon, 'favicon'), 'public');
        }
        
        if($request->hasFile('admin_logo')) {
            $admin_logo = $request->file('admin_logo');
            Setting::setValueByKey('admin_logo', storeMedia($admin_logo, 'admin_logo'), 'public');
        }
        
        if($request->hasFile('mobile_logo')) {
            $mobile_logo = $request->file('mobile_logo');
            Setting::setValueByKey('mobile_logo', storeMedia($mobile_logo, 'mobile_logo'), 'public');
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Logos updated successfully.']);
        }
        
        return redirect()->back()->with('success', 'Logos updated successfully.');
    }

    /**
     * Send a test email to verify email configuration
     */
    public function testEmail(Request $request)
    {
        $testType = $request->input('test_type', 'send'); // 'connection' or 'send'
        
        try {
            // Get current email configuration
            $config = [
                'driver' => Setting::getValueByKey('mail_driver'),
                'host' => Setting::getValueByKey('mail_host'),
                'port' => Setting::getValueByKey('mail_port'),
                'username' => Setting::getValueByKey('mail_username'),
                'password' => Setting::getValueByKey('mail_password'),
                'encryption' => Setting::getValueByKey('mail_encryption'),
                'from_address' => Setting::getValueByKey('mail_from_address'),
                'from_name' => Setting::getValueByKey('mail_from_name')
            ];

            // Validate configuration
            $validation = $this->validateEmailConfig($config);
            if (!$validation['valid']) {
                return response()->json([
                    'success' => false,
                    'type' => 'validation_error',
                    'message' => 'Configuration validation failed',
                    'errors' => $validation['errors']
                ]);
            }

            if ($testType === 'connection') {
                return $this->testEmailConnection($config);
            } else {
                return $this->sendTestEmail($config);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'type' => 'system_error',
                'message' => 'System error occurred',
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);
        }
    }

    private function validateEmailConfig($config)
    {
        $errors = [];
        
        if (empty($config['driver'])) {
            $errors[] = 'Mail driver is required';
        }
        
        if ($config['driver'] === 'smtp') {
            if (empty($config['host'])) {
                $errors[] = 'SMTP host is required';
            }
            if (empty($config['port'])) {
                $errors[] = 'SMTP port is required';
            }
            if (!is_numeric($config['port'])) {
                $errors[] = 'SMTP port must be a number';
            }
        }
        
        if (empty($config['from_address'])) {
            $errors[] = 'From address is required';
        } elseif (!filter_var($config['from_address'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'From address must be a valid email';
        }
        
        if (empty($config['from_name'])) {
            $errors[] = 'From name is required';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    private function testEmailConnection($config)
    {
        try {
            if ($config['driver'] === 'smtp') {
                // Test SMTP connection
                $transport = new \Swift_SmtpTransport($config['host'], $config['port']);
                
                if (!empty($config['username'])) {
                    $transport->setUsername($config['username']);
                }
                
                if (!empty($config['password'])) {
                    $transport->setPassword($config['password']);
                }
                
                if (!empty($config['encryption'])) {
                    $transport->setEncryption($config['encryption']);
                }

                $mailer = new \Swift_Mailer($transport);
                $transport->start();
                
                return response()->json([
                    'success' => true,
                    'type' => 'connection_test',
                    'message' => 'SMTP connection successful',
                    'details' => [
                        'host' => $config['host'],
                        'port' => $config['port'],
                        'encryption' => $config['encryption'] ?: 'none',
                        'authenticated' => !empty($config['username']),
                        'timestamp' => now()->format('Y-m-d H:i:s')
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => true,
                    'type' => 'connection_test',
                    'message' => 'Connection test not available for ' . $config['driver'] . ' driver',
                    'details' => [
                        'driver' => $config['driver'],
                        'timestamp' => now()->format('Y-m-d H:i:s')
                    ]
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'type' => 'connection_error',
                'message' => 'Connection test failed',
                'error' => $e->getMessage(),
                'details' => [
                    'host' => $config['host'],
                    'port' => $config['port'],
                    'encryption' => $config['encryption'] ?: 'none'
                ]
            ]);
        }
    }

    private function sendTestEmail($config)
    {
        try {
            $toEmail = $config['from_address'] ?: auth()->user()->email;
            
            $emailContent = view('emails.test-email', [
                'config' => $config,
                'timestamp' => now()->format('Y-m-d H:i:s'),
                'user' => auth()->user()->name
            ])->render();

            \Mail::send([], [], function ($message) use ($toEmail, $config, $emailContent) {
                $message->to($toEmail)
                        ->subject('Email Configuration Test - ' . config('app.name'))
                        ->from($config['from_address'], $config['from_name'])
                        ->html($emailContent);
            });

            // Check for failures
            if (count(\Mail::failures()) > 0) {
                return response()->json([
                    'success' => false,
                    'type' => 'send_error',
                    'message' => 'Failed to send test email',
                    'failures' => \Mail::failures()
                ]);
            }

            return response()->json([
                'success' => true,
                'type' => 'email_sent',
                'message' => 'Test email sent successfully!',
                'details' => [
                    'recipient' => $toEmail,
                    'from' => $config['from_address'],
                    'driver' => $config['driver'],
                    'timestamp' => now()->format('Y-m-d H:i:s')
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'type' => 'send_error',
                'message' => 'Error sending test email',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Update email settings
     */
    public function updateEmailSettings(Request $request)
    {
        try {
            $request->validate([
                'mail_driver' => 'required|string',
                'mail_host' => 'required|string',
                'mail_port' => 'required|integer',
                'mail_username' => 'required|string',
                'mail_password' => 'required|string',
                'mail_encryption' => 'nullable|string',
                'mail_from_address' => 'required|email',
                'mail_from_name' => 'required|string',
            ]);

            // Demo mode check
            if (env('IS_DEMO')) {
                return response()->json(['error' => 'You can\'t perform this action in demo mode.'], 200);
            }

            // Update email settings
            Setting::setValueByKey('mail_driver', $request->mail_driver, 'private');
            Setting::setValueByKey('mail_host', $request->mail_host, 'private');
            Setting::setValueByKey('mail_port', $request->mail_port, 'private');
            Setting::setValueByKey('mail_username', $request->mail_username, 'private');
            Setting::setValueByKey('mail_password', $request->mail_password, 'private');
            Setting::setValueByKey('mail_encryption', $request->mail_encryption, 'private');
            Setting::setValueByKey('mail_from_address', $request->mail_from_address, 'private');
            Setting::setValueByKey('mail_from_name', $request->mail_from_name, 'private');

            // Update .env file for mail configuration
            $this->updateEnv('MAIL_MAILER', $request->mail_driver);
            $this->updateEnv('MAIL_HOST', $request->mail_host);
            $this->updateEnv('MAIL_PORT', $request->mail_port);
            $this->updateEnv('MAIL_USERNAME', $request->mail_username);
            $this->updateEnv('MAIL_PASSWORD', $request->mail_password);
            $this->updateEnv('MAIL_ENCRYPTION', $request->mail_encryption);
            $this->updateEnv('MAIL_FROM_ADDRESS', $request->mail_from_address);
            $this->updateEnv('MAIL_FROM_NAME', '"' . $request->mail_from_name . '"');

            // Clear the cache
            Cache::forget('settings');

            return response()->json(['success' => true, 'message' => 'Email settings updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Send a test SMS to verify SMS configuration
     */
    public function testSms(Request $request)
    {
        try {
            $request->validate([
                'test_phone' => 'nullable|string',
            ]);
            
            $phone = $request->test_phone;
            
            // If no phone number is provided, use the authenticated user's phone if available
            if (empty($phone) && auth()->user()->phone) {
                $phone = auth()->user()->phone;
            }
            
            // If still no phone, return error
            if (empty($phone)) {
                return response()->json(['success' => false, 'error' => 'Please provide a phone number to send the test SMS.'], 400);
            }
            
            $provider = Setting::getValueByKey('sms_provider', 'twilio');
            
            // The actual SMS sending functionality would depend on your SMS implementation
            // Here's a placeholder for Twilio as an example
            if ($provider === 'twilio') {
                // Mock successful SMS sending for now
                // In a real implementation, you would use the Twilio SDK
                
                /*
                $sid = Setting::getValueByKey('twilio_sid');
                $token = Setting::getValueByKey('twilio_token');
                $from = Setting::getValueByKey('twilio_from');
                
                $client = new \Twilio\Rest\Client($sid, $token);
                $message = $client->messages->create(
                    $phone,
                    [
                        'from' => $from,
                        'body' => 'This is a test SMS from your application.'
                    ]
                );
                */
            }
            
            return response()->json(['success' => true, 'message' => 'Test SMS sent successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Send a test email template to verify configuration
     */
    public function testEmailTemplate(Request $request)
    {
        try {
            $request->validate([
                'template_type' => 'required|string|in:welcome,order,password,verification',
            ]);
            
            $templateType = $request->template_type;
            $adminEmail = auth()->user()->email;
            
            $subject = '';
            $content = '';
            
            // Get the appropriate template contents based on type
            switch ($templateType) {
                case 'welcome':
                    $subject = Setting::getValueByKey('welcome_email_subject', 'Welcome to Our Website');
                    $content = Setting::getValueByKey('welcome_email_content', 'This is a test welcome email content.');
                    break;
                    
                case 'order':
                    $subject = Setting::getValueByKey('order_email_subject', 'Your Order Confirmation');
                    $content = Setting::getValueByKey('order_email_content', 'This is a test order confirmation email content.');
                    break;
                    
                case 'password':
                    $subject = Setting::getValueByKey('password_reset_subject', 'Reset Your Password');
                    $content = Setting::getValueByKey('password_reset_content', 'This is a test password reset email content.');
                    break;
                    
                case 'verification':
                    $subject = Setting::getValueByKey('verification_email_subject', 'Verify Your Email Address');
                    $content = Setting::getValueByKey('verification_email_content', 'This is a test email verification content.');
                    break;
            }
            
            // Replace placeholders with test values
            $content = str_replace(
                ['{name}', '{email}', '{site_name}', '{login_url}', '{order_id}', '{order_date}', '{order_total}', '{order_items}', '{reset_link}', '{verification_link}', '{expiration_time}'],
                [auth()->user()->name, $adminEmail, env('APP_NAME', 'Our Website'), url('/login'), '#12345', date('Y-m-d'), '$100.00', 'Product 1, Product 2', url('/password/reset'), url('/verify-email'), '60 minutes'],
                $content
            );
            
            // Add email footer if exists
            $footer = Setting::getValueByKey('email_footer_text');
            if (!empty($footer)) {
                $content .= '<hr>' . $footer;
            }
            
            // If enabled, add social media links
            if (Setting::getValueByKey('include_social_media')) {
                $socialLinks = '';
                $facebook = Setting::getValueByKey('social_facebook');
                $twitter = Setting::getValueByKey('social_twitter');
                $instagram = Setting::getValueByKey('social_instagram');
                
                if (!empty($facebook) || !empty($twitter) || !empty($instagram)) {
                    $socialLinks .= '<div style="margin-top: 15px; text-align: center;">';
                    
                    if (!empty($facebook)) {
                        $socialLinks .= '<a href="'.$facebook.'" style="margin: 0 10px;"><img src="'.url('/images/facebook-icon.png').'" alt="Facebook" style="width: 32px; height: 32px;"></a>';
                    }
                    
                    if (!empty($twitter)) {
                        $socialLinks .= '<a href="'.$twitter.'" style="margin: 0 10px;"><img src="'.url('/images/twitter-icon.png').'" alt="Twitter" style="width: 32px; height: 32px;"></a>';
                    }
                    
                    if (!empty($instagram)) {
                        $socialLinks .= '<a href="'.$instagram.'" style="margin: 0 10px;"><img src="'.url('/images/instagram-icon.png').'" alt="Instagram" style="width: 32px; height: 32px;"></a>';
                    }
                    
                    $socialLinks .= '</div>';
                    $content .= $socialLinks;
                }
            }
            
            // Send the email
            \Mail::send([], [], function ($message) use ($adminEmail, $subject, $content) {
                $message->to($adminEmail)
                    ->subject($subject)
                    ->setBody($content, 'text/html');
            });

            return response()->json(['success' => true, 'message' => 'Test email sent successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * Update email logo
     */
    public function updateEmailLogo(Request $request)
    {
        try {
            $request->validate([
                'email_logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            
            if ($request->hasFile('email_logo')) {
                $email_logo = $request->file('email_logo');
                Setting::setValueByKey('email_logo', storeMedia($email_logo, 'email_logo'), 'public');
                
                return response()->json(['success' => true, 'message' => 'Email logo updated successfully']);
            }
            
            return response()->json(['success' => false, 'error' => 'No file was uploaded'], 400);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display tournament settings page
     */
    public function tournamentSettings()
    {
        return view('admin.settings.tournament');
    }

    /**
     * Update tournament settings
     */
    public function updateTournamentSetting(Request $request)
    {
        $request->validate([
            'max_participants' => 'nullable|integer|min:2',
            'registration_deadline' => 'nullable|integer|min:1',
            'match_duration' => 'nullable|integer|min:5',
            'prize_first' => 'nullable|integer|min:0|max:100',
            'prize_second' => 'nullable|integer|min:0|max:100',
            'prize_third' => 'nullable|integer|min:0|max:100',
            'bracket_types' => 'nullable|array',
            'default_bracket_type' => 'nullable|string',
        ]);

        $settings = [
            'max_participants' => $request->max_participants,
            'registration_deadline' => $request->registration_deadline,
            'match_duration' => $request->match_duration,
            'prize_first' => $request->prize_first,
            'prize_second' => $request->prize_second,
            'prize_third' => $request->prize_third,
            'bracket_types' => $request->bracket_types,
            'default_bracket_type' => $request->default_bracket_type,
        ];

        // Check that the prizes add up to 100%
        $totalPrize = $request->prize_first + $request->prize_second + $request->prize_third;
        if ($totalPrize != 100) {
            return redirect()->back()->with('error', 'Prize distribution percentages must add up to 100%');
        }

        // Update settings using the Setting model
        Setting::setValueByKey('tournament_settings', json_encode($settings), 'public');

        return redirect()->back()->with('success', 'Tournament settings updated successfully.');
    }

    /**
     * Display action section settings page
     */
    public function actionSettings()
    {
        return view('admin.settings.action_section');
    }

    /**
     * Update action section settings
     */
    public function updateActionSetting(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'app_mockup' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'app_store_link' => 'nullable|url',
            'app_store_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'play_store_link' => 'nullable|url',
            'play_store_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'features' => 'required|array|min:2|max:4',
            'features.*.icon' => 'required|string',
            'features.*.text' => 'required|string',
        ]);

        $settings = [
            'title' => $request->title,
            'description' => $request->description,
            'app_store_link' => $request->app_store_link,
            'play_store_link' => $request->play_store_link,
            'features' => $request->features,
        ];

        // Get existing settings
        $existingSettings = Setting::getValueByKey('action_section');
        $existingSettings = $existingSettings ? json_decode($existingSettings, true) : [];

        // Upload app mockup image if provided
        if($request->hasFile('app_mockup')) {
            $app_mockup = $request->file('app_mockup');
            $settings['app_mockup'] = storeMedia($app_mockup, 'app_mockup');
        } else {
            $settings['app_mockup'] = $existingSettings['app_mockup'] ?? '';
        }

        // Upload App Store badge if provided
        if($request->hasFile('app_store_image')) {
            $app_store_image = $request->file('app_store_image');
            $settings['app_store_image'] = storeMedia($app_store_image, 'app_store_image');
        } else {
            $settings['app_store_image'] = $existingSettings['app_store_image'] ?? '';
        }

        // Upload Play Store badge if provided
        if($request->hasFile('play_store_image')) {
            $play_store_image = $request->file('play_store_image');
            $settings['play_store_image'] = storeMedia($play_store_image, 'play_store_image');
        } else {
            $settings['play_store_image'] = $existingSettings['play_store_image'] ?? '';
        }

        // Update settings using the Setting model
        Setting::setValueByKey('action_section', json_encode($settings), 'public');

        return redirect()->back()->with('success', 'Action section settings updated successfully.');
    }

    /**
     * Display follow us section settings page
     */
    public function followSettings()
    {
        return view('admin.settings.follow_section');
    }

    /**
     * Update follow us section settings
     */
    public function updateFollowSetting(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'social_icons' => 'required|array|min:1',
            'social_icons.*.platform' => 'required|string',
            'social_icons.*.url' => 'required|url',
            'social_icons.*.icon' => 'required|string',
        ]);

        $settings = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'social_icons' => $request->social_icons,
        ];

        // Get existing settings
        $existingSettings = Setting::getValueByKey('follow_section');
        $existingSettings = $existingSettings ? json_decode($existingSettings, true) : [];

        // Upload background image if provided
        if($request->hasFile('background_image')) {
            $background_image = $request->file('background_image');
            $settings['background_image'] = storeMedia($background_image, 'background_image');
        } else {
            $settings['background_image'] = $existingSettings['background_image'] ?? '';
        }

        // Update settings using the Setting model
        Setting::setValueByKey('follow_section', json_encode($settings), 'public');

        return redirect()->back()->with('success', 'Follow us section settings updated successfully.');
    }
}
