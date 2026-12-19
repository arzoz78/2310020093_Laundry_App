<?php

namespace App\Services;

use App\Models\AuditLog;

class AuditService
{
    /**
     * Catat audit log.
     */
    public function log(
        string $action,
        ?string $subjectType = null,
        ?int $subjectId = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): AuditLog {
        return AuditLog::create([
            'user_id'      => auth()->id(),
            'branch_id'    => session('active_branch_id'),
            'action'       => $action,
            'subject_type' => $subjectType,
            'subject_id'   => $subjectId,
            'old_values'   => $oldValues,
            'new_values'   => $newValues,
            'ip_address'   => request()->ip(),
            'user_agent'   => substr((string) request()->userAgent(), 0, 255),
            'created_at'   => now(),
        ]);
    }
}
