@component('mail::message')
{{-- Optional logo --}}
<p style="text-align:center;margin-bottom:8px;">
  <img src="{{ asset('images/nasugview-logo.png') }}" alt="Nasugview Logo" style="max-height:36px;">
</p>

# Your Registration on {{ $appName }}

Dear {{ $recipientName }},

Welcome! You are now registered in the {{ $appName }}.

Simply log in at the link below to access your account. If you need help with your password, click **“Forgot Password?”** on the login screen.

@component('mail::button', ['url' => $loginUrl])
Go to Login
@endcomponent

**Login Credentials**

- **Email:** {{ $email }}  
- **Password:** {{ $passwordPlain }}  

Sincerely,  
**Nasugview Administrator**  
[{{ $loginUrl }}]({{ $loginUrl }})

<small>This is an automatically generated email. Please do not reply.</small>
@endcomponent
