<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function attemptLogin(string $email, string $password, bool $remember, string $throttleKey, Request $request): User
    {
        if (! Auth::attempt(['email' => $email, 'password' => $password, 'is_active' => true], $remember)) {
            RateLimiter::hit($throttleKey, 60);

            $this->auditLogService->log(
                module: 'auth',
                action: 'login_failed',
                description: "Percobaan login gagal untuk email: {$email}",
                request: $request,
            );

            throw ValidationException::withMessages([
                'email' => 'Email atau password salah, atau akun tidak aktif.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        $this->auditLogService->log(
            module: 'auth',
            action: 'login',
            description: "User {$user->email} berhasil login",
            user: $user,
            request: $request,
        );

        return $user;
    }

    public function logout(Request $request): void
    {
        $user = Auth::user();

        if ($user) {
            $this->auditLogService->log(
                module: 'auth',
                action: 'logout',
                description: "User {$user->email} logout",
                user: $user,
                request: $request,
            );
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
