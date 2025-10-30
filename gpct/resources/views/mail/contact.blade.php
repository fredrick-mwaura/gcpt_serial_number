<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Form Submission</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
        .content { background: #f9f9f9; padding: 30px; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #667eea; }
        .message { background: white; padding: 20px; border-left: 4px solid #667eea; margin: 20px 0; }
        .footer { background: #333; color: white; padding: 20px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>New Contact Form Submission</h1>
            <p>GP Consulting & Transport GmbH</p>
        </div>
        
        <div class="content">
            <div class="field">
                <span class="label">Full Name:</span> {{ $fullName }}
            </div>
            <div class="field">
                <span class="label">Email:</span> {{ $email }}
            </div>
            <div class="field">
                <span class="label">Phone:</span> {{ $phone }}
            </div>
            <div class="field">
                <span class="label">City:</span> {{ $city }}
            </div>
            <div class="field">
                <span class="label">Interest:</span> {{ $interest }}
            </div>
            <div class="field">
                <span class="label">Submitted:</span> {{ $submitted_at }}
            </div>
            
            <div class="message">
                <strong>Message:</strong><br>
                {{ nl2br(e($message)) }}
            </div>
        </div>
        
        <div class="footer">
            <p>This email was sent from the contact form on GP Consulting & Transport GmbH website.</p>
            <p>IP Address: {{ $ip_address }}</p>
        </div>
    </div>
</body>
</html>