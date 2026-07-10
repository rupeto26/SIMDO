<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogService
{
    public function log(string $module, string $action, ?string $description = null, ?User $user = null, ?Request $request = null): AuditLog
    {
        return AuditLog::create([
            'user_id' => $user?->id,
            'module' => $module,
            'action' => $action,
            'description' => $description,
            'ip_address' => $request?->ip(),
        ]);
    }
}
