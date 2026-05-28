<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ParameterSistemModel;

class Parameter extends BaseController
{
    protected ParameterSistemModel $model;

    public function __construct()
    {
        $this->model = new ParameterSistemModel();
    }

    public function index(): string
    {
        $params = $this->model->orderBy('param_key', 'ASC')->findAll();
        return view('admin/parameter/index', [
            'page_title'    => 'Parameter Sistem',
            'page_subtitle' => 'Pengaturan threshold rasio & SLA',
            'params'        => $params,
        ]);
    }

    public function update()
    {
        $values = $this->request->getPost('values') ?? [];
        $updatedKeys = [];

        foreach ($values as $key => $value) {
            $row = $this->model->where('param_key', $key)->first();
            if ($row === null) continue;
            if ((string) $row['param_value'] !== (string) $value) {
                $this->model->update($row['id'], ['param_value' => $value]);
                audit_log('s_parameter_sistem', $row['id'], 'update', $row, ['param_value' => $value]);
                $updatedKeys[] = $key;
            }
        }

        return redirect()->to('/admin/parameter')->with('success',
            count($updatedKeys) > 0
                ? 'Parameter diperbarui: ' . implode(', ', $updatedKeys)
                : 'Tidak ada perubahan.');
    }
}
