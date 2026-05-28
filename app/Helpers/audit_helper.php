<?php

if (! function_exists('audit_log')) {
    function audit_log(string $table, int $recordId, string $action, ?array $old = null, ?array $new = null): void
    {
        $auditModel = new \App\Models\AuditTrailModel();
        $request    = service('request');

        $auditModel->insert([
            'user_id'    => session()->get('user_id'),
            'table_name' => $table,
            'record_id'  => $recordId,
            'action'     => $action,
            'old_data'   => $old !== null ? json_encode($old, JSON_UNESCAPED_UNICODE) : null,
            'new_data'   => $new !== null ? json_encode($new, JSON_UNESCAPED_UNICODE) : null,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => substr((string) $request->getUserAgent(), 0, 255),
        ]);
    }
}
