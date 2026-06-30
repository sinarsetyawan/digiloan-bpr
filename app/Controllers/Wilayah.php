<?php

namespace App\Controllers;

use App\Models\WilayahModel;

/**
 * Endpoint AJAX untuk dropdown alamat berjenjang
 * (provinsi -> kota -> kecamatan -> kelurahan).
 */
class Wilayah extends BaseController
{
    protected WilayahModel $model;

    public function __construct()
    {
        $this->model = new WilayahModel();
    }

    public function kota(string $kodeProvinsi)
    {
        return $this->response->setJSON($this->model->kotaByProvinsi($kodeProvinsi));
    }

    public function kecamatan(string $kodeKota)
    {
        return $this->response->setJSON($this->model->kecamatanByKota($kodeKota));
    }

    public function kelurahan(string $kodeKecamatan)
    {
        return $this->response->setJSON($this->model->kelurahanByKecamatan($kodeKecamatan));
    }
}
