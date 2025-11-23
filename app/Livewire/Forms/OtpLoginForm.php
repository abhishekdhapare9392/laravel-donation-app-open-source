<?php

namespace App\Livewire\Forms;

use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;

class OtpLoginForm extends Form
{
    #[Validate('required|digits:10')]
    public string $mobile = '';

    #[Validate('required|digits:6')]
    public string $otp = '';

    public bool $otpSent = false;

    public bool $isLoading = false;

    /**
     * Send OTP to mobile number
     */
    public function sendOtp(): void
    {
        $this->validate(['mobile' => 'required|digits:10']);
        $this->ensureIsNotRateLimited();

        $user = User::where('mobile', $this->mobile)
            ->where('role', 'volunteer')
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'form.mobile' => 'No volunteer found with this mobile number.',
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'form.mobile' => 'Your account is pending approval. Please contact administrator.',
            ]);
        }

        // Generate 6-digit OTP
        $otpCode = str_pad((string) rand(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP (expires in 10 minutes)
        $user->update([
            'otp_code' => $otpCode,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        // In production, send SMS here using a service like Twilio, AWS SNS, etc.
        // For now, we'll log it (you can check logs or use a test OTP)
        \Log::info("OTP for {$this->mobile}: {$otpCode}");

        $this->otpSent = true;
        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Verify OTP and authenticate
     */
    public function verifyOtp(): void
    {
        $this->validate(['otp' => 'required|digits:6']);
        $this->ensureIsNotRateLimited();

        $user = User::where('mobile', $this->mobile)
            ->where('role', 'volunteer')
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'form.otp' => 'Invalid OTP.',
            ]);
        }

        // Check if OTP is valid and not expired
        if (! $user->otp_code ||
            $user->otp_code !== $this->otp ||
            ! $user->otp_expires_at ||
            $user->otp_expires_at->isPast()) {

            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'form.otp' => 'Invalid or expired OTP. Please request a new one.',
            ]);
        }

        // Clear OTP
        $user->update([
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        // Login the user
        auth()->login($user);
        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Reset OTP form
     */
    public function resetOtp(): void
    {
        $this->otpSent = false;
        $this->otp = '';
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'form.mobile' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->mobile).'|'.request()->ip());
    }
}
