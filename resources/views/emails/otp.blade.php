<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP - {{ $appName }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        
        .email-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .email-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        
        .email-body {
            padding: 40px 30px;
        }
        
        .otp-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin: 30px 0;
        }
        
        .otp-code {
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 8px;
            margin: 15px 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .otp-label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 10px;
        }
        
        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 20px;
            margin: 25px 0;
        }
        
        .warning-box h4 {
            color: #856404;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        
        .warning-box p {
            color: #856404;
            margin: 0;
            font-size: 14px;
        }
        
        .email-footer {
            background: #f8f9fa;
            padding: 25px 30px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            border-top: 1px solid #dee2e6;
        }
        
        .brand-logo {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 24px;
        }
        
        .expiry-info {
            background: #e7f3ff;
            border: 1px solid #b8daff;
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
        
        .expiry-info .clock-icon {
            color: #0066cc;
            font-size: 18px;
            margin-right: 8px;
        }
        
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        
        .copy-button {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 15px;
            color: #6c757d;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .copy-button:hover {
            background: #e9ecef;
            border-color: #adb5bd;
            color: #495057;
        }
        
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            
            .email-body {
                padding: 30px 20px;
            }
            
            .email-header {
                padding: 25px 20px;
            }
            
            .otp-code {
                font-size: 28px;
                letter-spacing: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Email Header -->
        <div class="email-header">
            <div class="brand-logo">🔐</div>
            <h1>Password Reset Request</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">{{ $appName }}</p>
        </div>
        
        <!-- Email Body -->
        <div class="email-body">
            <h2 style="color: #333; margin-bottom: 20px;">Hello {{ $userName }}!</h2>
            
            <p>We received a request to reset your password. Use the verification code below to complete your password reset:</p>
            
            <!-- OTP Container -->
            <div class="otp-container">
                <div class="otp-label">Your Verification Code</div>
                <div class="otp-code">{{ $otp }}</div>
                <div style="font-size: 12px; opacity: 0.8;">Enter this code to verify your identity</div>
            </div>
            
            <!-- Expiry Info -->
            <div class="expiry-info">
                <span class="clock-icon">⏰</span>
                <strong>This code expires in {{ $expiryMinutes }} minute{{ $expiryMinutes > 1 ? 's' : '' }}</strong>
            </div>
            
            <!-- Copy Button -->
            <div class="button-container">
                <a href="#" class="copy-button" onclick="copyOTP()" id="copyBtn">
                    📋 Click to Copy Code
                </a>
            </div>
            
            <!-- Security Warning -->
            <div class="warning-box">
                <h4>🛡️ Security Notice</h4>
                <p><strong>Never share this code with anyone.</strong> {{ $appName }} staff will never ask for your verification code. If you didn't request this password reset, please ignore this email or contact our support team.</p>
            </div>
            
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                <p style="margin: 0; color: #666; font-size: 14px;">
                    <strong>Having trouble?</strong> If you're having difficulty with the password reset process, please contact our support team for assistance.
                </p>
            </div>
        </div>
        
        <!-- Email Footer -->
        <div class="email-footer">
            <p style="margin: 0 0 10px 0;">
                <strong>{{ $appName }}</strong><br>
                This is an automated email, please do not reply.
            </p>
            <p style="margin: 0; font-size: 12px; color: #999;">
                © {{ date('Y') }} {{ $appName }}. All rights reserved.