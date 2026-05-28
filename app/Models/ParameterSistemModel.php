<?php

namespace App\Models;

use CodeIgniter\Model;

class ParameterSistemModel extends Model
{
    protected $table         = 's_parameter_sistem';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['param_key', 'param_value', 'param_type', 'keterangan'];

    public function getValue(string $key, string $default = ''): string
    {
        $row = $this->where('param_key', $key)->first();
        return $row['param_value'] ?? $default;
    }

    public function allAsKeyValue(): array
    {
        $rows = $this->orderBy('param_key', 'ASC')->findAll();
        $out  = [];
        foreach ($rows as $r) {
            $out[$r['param_key']] = $r;
        }
        return $out;
    }
}
