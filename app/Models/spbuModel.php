<?php

namespace App\Models;

use CodeIgniter\Model;

class SpbuModel extends Model
{
    protected $table            = 'spbu';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_spbu', 'alamat', 'latitude', 'longitude'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'nama_spbu' => 'required|max_length[100]',
        'alamat'    => 'required',
        'latitude'  => 'decimal',
        'longitude' => 'decimal'
    ];

    protected $validationMessages = [
        'nama_spbu' => [
            'required' => 'Nama SPBU harus diisi',
            'max_length' => 'Nama SPBU maksimal 100 karakter'
        ],
        'alamat' => [
            'required' => 'Alamat SPBU harus diisi'
        ]
    ];

    protected $skipValidation = false;

    public function getSpbu($id = false)
    {
        if ($id === false) {
            return $this->findAll();
        }

        return $this->where(['id' => $id])->first();
    }

    public function search($keyword)
    {
        return $this->like('nama_spbu', $keyword)
                    ->orLike('alamat', $keyword)
                    ->findAll();
    }
}