<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Configuration Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
        }
        .success-badge {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
            margin: 20px 0;
            font-weight: bold;
        }
        .config-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .config-info h3 {
            color: #495057;
            margin-top: 0;
        }
        .config-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .config-item:last-child {
            border-bottom: none;
        }
        .config-label {
            font-weight: bold;
            color: #6c757d;
        }
        .config-value {
            color: #495057;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📧 Email Configuration Test</h1>
            <div class="success-badge">✅ Configuration Working!</div>
        </div>

        <p>Hello <strong>{{ $user }}</strong>,</p>
        
        <p>Congratulations! If you're reading this email, it means your email configuration is working correctly. This test email was sent to verify that your outgoing email server settings are properly configured.</p>

        <div class="config-info">
            <h3>📋 Configuration Details</h3>
            <div class="config-item">
                <span class="config-label">Mail Driver:</span>
                <span class="config-value">{{ strtoupper($config['driver']) }}</span>
            </div>
            @if($config['driver'] === 'smtp')
            <div class="config-item">
                <span class="config-label">SMTP Host:</span>
                <span class="config-value">{{ $config['host'] }}</span>
            </div>
            <div class="config-item">
                <span class="config-label">SMTP Port:</span>
                <span class="config-value">{{ $config['port'] }}</span>
            </div>
            <div class="config-item">
                <span class="config-label">Encryption:</span>
                <span class="config-value">{{ strtoupper($config['encryption'] ?: 'None') }}</span>
            </div>
            @endif
            <div class="config-item">
                <span class="config-label">From Address:</span>
                <span class="config-value">{{ $config['from_address'] }}</span>
            </div>
            <div class="config-item">
                <span class="config-label">From Name:</span>
                <span class="config-value">{{ $config['from_name'] }}</span>
            </div>
            <div class="config-item">
                <span class="config-label">Test Sent At:</span>
                <span class="config-value">{{ $timestamp }}</span>
            </div>
        </div>

        <p><strong>What this means:</strong></p>
        <ul>
            <li>✅ Your email server connection is working</li>
            <li>✅ Authentication credentials are correct</li>
            <li>✅ Email delivery is functioning properly</li>
            <li>✅ Your application can send emails successfully</li>
        </ul>

        <p>You can now confidently use your email system for sending notifications, password resets, and other automated emails from your application.</p>

        <div class="footer">
            <p>This is an automated test email from <strong>{{ config('app.name') }}</strong></p>
            <p>Generated on {{ $timestamp }}</p>
        </div>
    </div>
</body>
</html>