<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditTrailModel extends Model
{
    protected $table            = 's_audit_trail';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
    protected $allowedFields    = ['user_id', 'table_name', 'record_id', 'action', 'old_data', 'new_data', 'ip_address', 'user_agent'];

    public function paginateWithUser(?string $tableFilter = null, ?int $userFilter = null, int $perPage = 15)
    {
        $builder = $this->select('s_audit_trail.*, s_users.nama_lengkap as user_name, s_users.username')
                        ->join('s_users', 's_users.id = s_audit_trail.user_id', 'left');

        if (! empty($tableFilter)) {
            $builder->where('table_name', $tableFilter);
        }
        if (! empty($userFilter)) {
            $builder->where('user_id', $userFilter);
        }

        return $builder->orderBy('s_audit_trail.id', 'DESC')->paginate($perPage);
    }
}
