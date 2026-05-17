<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SmsController extends Controller
{
    public function sendSms(Request $request)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $phone = $validated['phone'];

        $otp = rand(100000, 999999);

        $response = Http::withToken(config('services.repohive_sms.token'))
            ->acceptJson()
            ->timeout(30)
            ->post(
                rtrim(config('services.repohive_sms.base_url'), '/') . '/messages',
                [
                    'phone' => $phone,
                    'message' => 'Your TCC verification code is ' . $otp . '. Do not share this to anyone!',
                ]
            );

        if ($response->successful()) {
            return redirect()->route('otp.verify')
                ->with([
                    'otp_target' => $phone,
                    'otp_type' => 'phone',
                    'otp_code' => $otp,
                ]);
        }

        return back()->withInput()->with('sms_error', 'Failed to send OTP. Please try again.');
    }
}