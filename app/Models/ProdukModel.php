<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    
    protected $allowedFields = [
        'thumbnail', 
        'kategori', 
        'produk', 
        'harga'
    ];
    
    // ===== VALIDASI DATA =====
    // JANGAN require thumbnail, karena controller handle file upload sendiri
    protected $validationRules = [
        'thumbnail' => 'permit_empty|string|max_length[255]',
        'kategori' => 'required|string|max_length[100]',
        'produk' => 'required|string|max_length[100]',
        'harga' => 'required|integer|greater_than[0]'
    ];
    
    // ===== PESAN ERROR CUSTOM =====
    protected $validationMessages = [
        'thumbnail' => [
            'max_length' => 'Nama file maksimal 255 karakter'
        ],
        'kategori' => [
            'required' => 'Kategori harus diisi',
            'max_length' => 'Kategori maksimal 100 karakter'
        ],
        'produk' => [
            'required' => 'Nama produk harus diisi',
            'max_length' => 'Nama produk maksimal 100 karakter'
        ],
        'harga' => [
            'required' => 'Harga harus diisi',
            'integer' => 'Harga harus berupa angka',
            'greater_than' => 'Harga harus lebih dari 0'
        ]
    ];
    
    protected $useTimestamps = false;
}