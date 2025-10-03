<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsModel extends Model
{
    protected $table            = 'news';
    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false; // kalau mau pakai soft delete bisa diubah jadi true

    protected $allowedFields    = [
        'name',
        'title',
        'slug',
        'content',
        'image',
        'views',
        'created_at',
        'updated_at'
    ];

    // Otomatis isi created_at & updated_at
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';   // pakai format datetime
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
