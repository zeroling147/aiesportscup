<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // General Settings
        $this->createSetting('site_name', 'AI ESPORTS MASTERCUP', 'public');
        $this->createSetting('site_description', 'AI ESPORTS MASTERCUP - Tournament Management System', 'public');
        $this->createSetting('site_keywords', 'tournament, gaming, esports, brackets', 'public');
        $this->createSetting('site_url', env('APP_URL', 'http://localhost'), 'public');
        $this->createSetting('timezone', 'UTC', 'public');
        $this->createSetting('date_format', 'Y-m-d', 'public');
        $this->createSetting('time_format', 'H:i', 'public');
        
        // Logo Settings
        $this->createSetting('site_logo', 'uploads/logo/logo.png', 'public');
        $this->createSetting('favicon', 'uploads/logo/favicon.ico', 'public');
        $this->createSetting('admin_logo', 'uploads/logo/admin-logo.png', 'public');
        $this->createSetting('mobile_logo', 'uploads/logo/mobile-logo.png', 'public');
        $this->createSetting('email_logo', 'uploads/logo/email-logo.png', 'public');
        
        // Email Settings
        $this->createSetting('mail_driver', 'smtp', 'private');
        $this->createSetting('mail_host', 'smtp.mailtrap.io', 'private');
        $this->createSetting('mail_port', '2525', 'private');
        $this->createSetting('mail_username', '', 'private');
        $this->createSetting('mail_password', '', 'private');
        $this->createSetting('mail_encryption', 'tls', 'private');
        $this->createSetting('mail_from_address', 'vn@aiesportsmastercup.com', 'private');
        $this->createSetting('mail_from_name', 'AI ESPORTS MASTERCUP', 'private');
        
        // Email Template Settings
        $this->createSetting('welcome_email_subject', 'Welcome to AI ESPORTS MASTERCUP', 'public');
        $this->createSetting('welcome_email_content', 'Hello {name}, Welcome to AI ESPORTS MASTERCUP!', 'public');
        $this->createSetting('order_email_subject', 'Your Order Confirmation', 'public');
        $this->createSetting('order_email_content', 'Thank you for your order. Your order ID is {order_id}.', 'public');
        $this->createSetting('password_reset_subject', 'Reset Your Password', 'public');
        $this->createSetting('password_reset_content', 'Click here to reset your password: {reset_link}', 'public');
        $this->createSetting('verification_email_subject', 'Verify Your Email Address', 'public');
        $this->createSetting('verification_email_content', 'Please click on the link to verify your email: {verification_link}', 'public');
        $this->createSetting('email_footer_text', 'Copyright © ' . date('Y') . ' AI ESPORTS MASTERCUP. All rights reserved.', 'public');
        $this->createSetting('include_social_media', 'true', 'public');
        
        // SMS Settings
        $this->createSetting('sms_provider', 'twilio', 'private');
        $this->createSetting('twilio_sid', '', 'private');
        $this->createSetting('twilio_token', '', 'private');
        $this->createSetting('twilio_from', '', 'private');
        
        // Social Media Settings
        $this->createSetting('social_facebook', 'https://facebook.com', 'public');
        $this->createSetting('social_twitter', 'https://twitter.com', 'public');
        $this->createSetting('social_instagram', 'https://instagram.com', 'public');
        $this->createSetting('social_youtube', 'https://youtube.com', 'public');
        $this->createSetting('social_linkedin', 'https://linkedin.com', 'public');
        $this->createSetting('social_pinterest', 'https://pinterest.com', 'public');
        $this->createSetting('social_discord', 'https://discord.gg', 'public');
        $this->createSetting('social_twitch', 'https://twitch.tv', 'public');
        $this->createSetting('social_tiktok', 'https://tiktok.com', 'public');
        
        // Payment Settings
        $this->createSetting('currency', 'USD', 'public');
        $this->createSetting('currency_symbol', '$', 'public');
        $this->createSetting('payment_methods', json_encode(['paypal', 'stripe', 'bank']), 'public');
        $this->createSetting('paypal_mode', 'sandbox', 'private');
        $this->createSetting('paypal_client_id', '', 'private');
        $this->createSetting('paypal_secret', '', 'private');
        $this->createSetting('stripe_public_key', '', 'private');
        $this->createSetting('stripe_secret_key', '', 'private');
        $this->createSetting('bank_details', '', 'public');
        
        // Tournament Settings
        $defaultTournamentSettings = [
            'max_participants' => 32,
            'registration_deadline' => 24,
            'match_duration' => 30,
            'prize_first' => 60,
            'prize_second' => 30,
            'prize_third' => 10,
            'bracket_types' => ['single_elimination', 'double_elimination', 'round_robin'],
            'default_bracket_type' => 'single_elimination',
        ];
        $this->createSetting('tournament_settings', json_encode($defaultTournamentSettings), 'public');
        
        // Action Section Settings
        $defaultActionSettings = [
            'title' => 'Download Our App',
            'description' => 'Get the best tournament experience with our mobile app',
            'app_mockup' => 'uploads/app_mockup.png',
            'app_store_link' => 'https://apps.apple.com',
            'app_store_image' => 'uploads/app_store.png',
            'play_store_link' => 'https://play.google.com',
            'play_store_image' => 'uploads/play_store.png',
            'features' => [
                [
                    'icon' => 'fas fa-trophy',
                    'text' => 'Join tournaments on the go'
                ],
                [
                    'icon' => 'fas fa-bell',
                    'text' => 'Get match notifications'
                ],
                [
                    'icon' => 'fas fa-users',
                    'text' => 'Connect with other players'
                ]
            ]
        ];
        $this->createSetting('action_section', json_encode($defaultActionSettings), 'public');
        
        // Follow Section Settings
        $defaultFollowSettings = [
            'title' => 'Follow Us',
            'subtitle' => 'Stay connected with us on social media',
            'background_image' => 'uploads/follow_bg.jpg',
            'social_icons' => [
                [
                    'platform' => 'Facebook',
                    'url' => 'https://facebook.com',
                    'icon' => 'fab fa-facebook-f'
                ],
                [
                    'platform' => 'Twitter',
                    'url' => 'https://twitter.com',
                    'icon' => 'fab fa-twitter'
                ],
                [
                    'platform' => 'Instagram',
                    'url' => 'https://instagram.com',
                    'icon' => 'fab fa-instagram'
                ]
            ]
        ];
        $this->createSetting('follow_section', json_encode($defaultFollowSettings), 'public');
    }
    
    /**
     * Create or update a setting
     *
     * @param string $key
     * @param mixed $value
     * @param string $flag
     * @return void
     */
    protected function createSetting($key, $value, $flag = 'public')
    {
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'flag' => $flag]
        );
    }
}