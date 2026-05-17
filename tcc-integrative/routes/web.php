<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\EmailController;

Route::view('/', 'home')->name('home');

Route::get('/otp/phone', function() {
    return view('otp-phone');
})->name('otp.phone');

Route::post('/otp/phone', [SmsController::class, 'sendSms'])->name('otp.phone.send');

Route::get('/otp/email', function() {
    return view('otp-email');
})->name('otp.email');

Route::post('/otp/email', [EmailController::class, 'sendEmail'])->name('otp.email.send');

Route::get('/otp/verify', function() {
    return view('validate-otp');
})->name('otp.verify');

Route::post('/otp/verify', function() {
    $inputOtp = request('otp');
    $sessionOtp = session('otp_code');

    if (!$sessionOtp) {
        return back()->with('error', 'Session expired. Please request a new OTP.');
    }

    if ((string)$inputOtp === (string)$sessionOtp) {
        session()->forget('otp_code');
        return redirect()->route('home')->with('success', 'OTP verified successfully!');
    }

    return back()->with('error', 'Invalid OTP. Please try again.');
})->name('otp.verify.post');

Route::view('/mailbox', 'mailbox')->name('mailbox');
Route::view('/ai-chatbot', 'ai-chatbot')->name('ai-chatbot');