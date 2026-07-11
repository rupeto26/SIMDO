<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;

class AccountService
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function updatePassword(User $user, string $newPassword, Request $request): void
    {
        $user->update(['password' => $newPassword]);

        $this->auditLogService->log(
            module: 'account',
            action: 'update_password',
            description: "User {$user->email} mengubah password miliknya sendiri",
            user: $user,
            request: $request,
        );
    }
}
