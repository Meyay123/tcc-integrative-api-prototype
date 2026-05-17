<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmailController extends Controller
{
    public function sendEmail(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = $validated['email'];

        $otp = rand(100000, 999999);
        session(['otp_code' => $otp]);

        $response = Http::withToken(config('services.repohive_email.token'))
            ->acceptJson()
            ->timeout(30)
            ->post(
                rtrim(config('services.repohive_email.base_url'), '/') . '/email/send',
                [
                    'to' => $email,
                    'subject' => 'Your OTP Verification Code',
                    'html' => '<p>Your verification code is <strong>' . $otp . '</strong>. Do not share this to anyone!</p>',
                    'text' => 'Your verification code is ' . $otp . '. Do not share this to anyone!',
                ]
            );

        Log::info('Email API Response', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        if ($response->successful()) {
            return redirect()
                ->route('otp.verify')
                ->with([
                    'otp_target' => $email,
                    'otp_type' => 'email',
                ]);
        }

        return back()
            ->withInput()
            ->with('email_error', 'Failed to send OTP. Status: ' . $response->status() . ' - ' . $response->body());
    }
}