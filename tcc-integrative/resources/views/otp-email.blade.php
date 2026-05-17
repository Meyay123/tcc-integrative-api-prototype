<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Send OTP Email</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/styles.css') }}">
</head>
<body>
<div class="center-screen">
    <div class="card">
        <div class="brand">📧 Email Verification</div>
        <h1>Send OTP to Email</h1>
        <p class="muted">Enter your email address to receive a 6-digit verification code.</p>

        @if(session('email_error'))
            <div class="alert-error">{{ session('email_error') }}</div>
        @endif

        <form method="POST" action="{{ route('otp.email.send') }}">
            @csrf
            <label for="email">Email Address</label>
            <input id="email" name="email" type="email" 
                placeholder="example@company.com"
                value="{{ old('email') }}"
                required>

            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror

            <button class="btn primary" type="submit">Send OTP</button>
            <a class="link subtitle-link" href="{{ route('otp.phone') }}">Use phone instead</a>
            <a class="link subtitle-link" href="{{ route('home') }}">Back to hub</a>
        </form>
    </div>
</div>
<script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>