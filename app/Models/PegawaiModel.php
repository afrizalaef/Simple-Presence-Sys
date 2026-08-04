<?php

namespace App\Models;

use CodeIgniter\Model;

class PegawaiModel extends Model
{
    protected $table            = 'pegawai';
    // protected $primaryKey       = 'id';
    // protected $useAutoIncrement = true;
    // protected $returnType       = 'array';
    // protected $useSoftDeletes   = false;
    // protected $protectFields    = true;
    protected $allowedFields    = [
        'nip',
        'nama',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'jabatan',
        'info_presensi',
        'foto'
    ];

    // protected bool $allowEmptyInserts = false;
    // protected bool $updateOnlyChanged = true;

    // protected array $casts = [];
    // protected array $castHandlers = [];

    // // Dates
    // protected $useTimestamps = false;
    // protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    // // Validation
    // protected $validationRules      = [];
    // protected $validationMessages   = [];
    // protected $skipValidation       = false;
    // protected $cleanValidationRules = true;

    // // Callbacks
    // protected $allowCallbacks = true;
    // protected $beforeInsert   = [];
    // protected $afterInsert    = [];
    // protected $beforeUpdate   = [];
    // protected $afterUpdate    = [];
    // protected $beforeFind     = [];
    // protected $afterFind      = [];
    // protected $beforeDelete   = [];
    // protected $afterDelete    = [];

    public function getEmployeeDetail($id) //Important Join!!
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pegawai');
        $builder->select('pegawai.*, users.username, users.status, users.role, jabatan.jabatan');
        $builder->join('users', 'users.id_pegawai = pegawai.id');
        $builder->join('jabatan', 'jabatan.id = pegawai.jabatan', 'left');
        $builder->where('pegawai.id', $id);
        return $builder->get()->getRowArray();
    }

    // public function detailPegawai($id) //OLD Important Join!!
    // {
    //     $db = \Config\Database::connect();
    //     $builder = $db->table('pegawai');
    //     $builder->select('pegawai.*, users.username, users.status, users.role');
    //     $builder->join('users', 'users.id_pegawai = pegawai.id');
    //     $builder->where('pegawai.id', $id);
    //     return $builder->get()->getRowArray();
    // }

    public function getEditEmployee($id) //Important Join!!
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pegawai');
        $builder->select('pegawai.*, users.username, users.password, users.status, users.role, jabatan.jabatan AS nama_jabatan');
        $builder->join('users', 'users.id_pegawai = pegawai.id');
        $builder->join('jabatan', 'jabatan.id = pegawai.jabatan', 'left');
        $builder->where('pegawai.id', $id);
        return $builder->get()->getRowArray();
    }
}
