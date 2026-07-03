<?php

namespace App\Services;

use App\Models\AuditTrail;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    public static function log(
        string $action,
        string $table,
        int $recordId,
        mixed $oldValue = null,
        mixed $newValue = null,
        ?int $userId = null
    ): void {
        AuditTrail::create([
            'user_id'       => $userId ?? Auth::id(),
            'action'        => $action,
            'table_affected'=> $table,
            'record_id'     => $recordId,
            'old_value'     => $oldValue !== null ? json_encode($oldValue) : null,
            'new_value'     => $newValue !== null ? json_encode($newValue) : null,
            'timestamp'     => now(),
        ]);
    }
}
