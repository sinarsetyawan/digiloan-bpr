<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewChecklistItemModel extends Model
{
    protected $table         = 'review_checklist_item';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['modul_id', 'teks', 'urutan', 'is_active'];
}
