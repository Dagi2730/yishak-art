<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VerificationCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    public function requestCode(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'purpose' => 'required|in:register,reset',
        ]);

        $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        VerificationCode::create([
            'email' => $validated['email'],
            'code' => $code,
            'purpose' => $validated['purpose'],
            'expires_at' => now()->addMinutes(10),
        ]);

        $sent = false;
        try {
            Mail::raw("Your verification code is: {$code}\nThis code expires in 10 minutes.", function ($message) use ($validated) {
                $message->from('bentimedhin@gmail.com', 'Yishak Art')
                        ->to($validated['email'])
                        ->bcc('bentimedhin@gmail.com')
                        ->subject('Your Verification Code');
            });
            $sent = true;
        } catch (\Throwable $e) {
            // Mail not configured; continue with API response
        }

        return response()->json([
            'message' => 'Verification code sent.' . ($sent ? '' : ' (mail not configured, code available for development).'),
            'expires_in_seconds' => 600,
            'dev_code' => app()->environment('local') ? $code : null,
        ]);
    }

    public function verifyCode(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'purpose' => 'required|in:register,reset',
            'code' => 'required|string|size:6',
        ]);

        $record = VerificationCode::where('email', $validated['email'])
            ->where('purpose', $validated['purpose'])
            ->whereNull('used_at')
            ->orderByDesc('id')
            ->first();

        if (! $record) {
            return response()->json(['message' => 'No code found. Please request a new one.'], 422);
        }

        if (now()->greaterThan($record->expires_at)) {
            return response()->json(['message' => 'Code expired. Please request a new one.'], 422);
        }

        if ($record->code !== $validated['code']) {
            return response()->json(['message' => 'Invalid code.'], 422);
        }

        if ($validated['purpose'] === 'register') {
            // For registration, consume the code and mark email verified
            $record->update(['used_at' => now()]);
            $user = User::where('email', $validated['email'])->first();
            if ($user && is_null($user->email_verified_at)) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        } else {
            // For reset flow, DO NOT consume the code here; it will be consumed upon successful password reset
        }

        return response()->json(['message' => 'Verification successful.']);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $record = VerificationCode::where('email', $validated['email'])
            ->where('purpose', 'reset')
            ->whereNull('used_at')
            ->orderByDesc('id')
            ->first();

        if (! $record) {
            return response()->json(['message' => 'No code found. Please request a new one.'], 422);
        }

        if (now()->greaterThan($record->expires_at)) {
            return response()->json(['message' => 'Code expired. Please request a new one.'], 422);
        }

        if ($record->code !== $validated['code']) {
            return response()->json(['message' => 'Invalid code.'], 422);
        }

        $user = User::where('email', $validated['email'])->first();
        if (! $user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        $user->password = bcrypt($validated['password']);
        $user->save();

        $record->update(['used_at' => now()]);

        return response()->json(['message' => 'Password has been reset successfully.']);
    }
}


