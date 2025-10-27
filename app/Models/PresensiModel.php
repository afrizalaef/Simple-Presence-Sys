<?php

namespace App\Models;

use CodeIgniter\Model;

class PresensiModel extends Model
{
    protected $table            = 'presensi';
    // protected $primaryKey       = 'id';
    // protected $useAutoIncrement = true;
    // protected $returnType       = 'array';
    // protected $useSoftDeletes   = false;
    // protected $protectFields    = true;
    protected $allowedFields    = [
        'id_pegawai', // nip or id_pegawai?
        'tanggal_masuk',
        'jam_masuk',
        'foto_masuk',
        'tanggal_keluar',
        'jam_keluar',
        'foto_keluar'
    ];

    public function rekap_harian()
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('presensi');
        $builder->select('presensi.*, pegawai.nama, info_presensi.jam_masuk as jam_masuk_kantor');
        $builder->join('pegawai', 'pegawai.id = presensi.id_pegawai');
        $builder->join('info_presensi', 'info_presensi.id = pegawai.info_presensi');
        $builder->where('tanggal_masuk', date('Y-m-d'));
        return ($builder->get()->getResultArray());
    }

    public function rekap_harian_filter($filter_tanggal)
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('presensi');
        $builder->select('presensi.*, pegawai.nama, info_presensi.jam_masuk as jam_masuk_kantor');
        $builder->join('pegawai', 'pegawai.id = presensi.id_pegawai');
        $builder->join('info_presensi', 'info_presensi.id = pegawai.info_presensi');
        $builder->where('tanggal_masuk', $filter_tanggal);
        return ($builder->get()->getResultArray());
    }

    public function rekap_bulanan()
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('presensi');
        $builder->select('presensi.*, pegawai.nama, info_presensi.jam_masuk as jam_masuk_kantor');
        $builder->join('pegawai', 'pegawai.id = presensi.id_pegawai');
        $builder->join('info_presensi', 'info_presensi.id = pegawai.info_presensi');
        $builder->where('MONTH(tanggal_masuk)', date('m'));
        $builder->where('YEAR(tanggal_masuk)', date('Y'));
        return ($builder->get()->getResultArray());
    }

    public function rekap_user() //($id_pegawai = null)
    {
        // $builder = $this->db->table('presensi')
        //     ->select('pegawai.nama', 'tanggal_masuk', 'jam_masuk', 'tanggal_keluar', 'jam_keluar', 'jam_keluar_kantor')
        //     ->join('pegawai', 'pegawai.id_pegawai = presensi.id_pegawai');

        // if (!empty($id_pegawai)) {
        //     $builder->where('presensi.id_pegawai', $id_pegawai);
        // }

        $db      = \Config\Database::connect();
        $builder = $db->table('presensi');
        $builder->select('presensi.*, pegawai.nama, info_presensi.jam_masuk as jam_masuk_kantor');
        $builder->join('pegawai', 'pegawai.id = presensi.id_pegawai');
        $builder->join('info_presensi', 'info_presensi.id = pegawai.info_presensi');
        $builder->where('MONTH(tanggal_masuk)', date('m'));
        $builder->where('YEAR(tanggal_masuk)', date('Y'));
        return ($builder->get()->getResultArray());
    }

    // public function rekap_user_filter($bulan, $tahun, $id_pegawai = null)   //AI made
    // {
    //     $builder = $this->db->table('presensi')
    //         ->select('pegawai.nama', 'tanggal_masuk, jam_masuk, tanggal_keluar, jam_keluar, jam_masuk_kantor')
    //         ->join('pegawai', 'pegawai.id_pegawai = presensi.id_pegawai')
    //         ->where('MONTH(tanggal_masuk)', $bulan)
    //         ->where('YEAR(tanggal_masuk)', $tahun);

    //     if (!empty($id_pegawai)) {
    //         $builder->where('presensi.id_pegawai', $id_pegawai);
    //     }

    //     return $builder->get()->getResultArray();
    // }

    public function rekap_user_filter($filter_bulan, $filter_tahun, $filter_user)
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('presensi');
        $builder->select('presensi.*, pegawai.nama, info_presensi.jam_masuk as jam_masuk_kantor');
        $builder->join('pegawai', 'pegawai.id = presensi.id_pegawai');
        $builder->join('info_presensi', 'info_presensi.id = pegawai.info_presensi');
        $builder->where('MONTH(tanggal_masuk)', $filter_bulan);
        $builder->where('YEAR(tanggal_masuk)', $filter_tahun);
        $builder->where('pegawai.nama', $filter_user);
        return ($builder->get()->getResultArray());
    }

    public function rekap_bulanan_filter($filter_bulan, $filter_tahun)
    {
        $db      = \Config\Database::connect();
        $builder = $db->table('presensi');
        $builder->select('presensi.*, pegawai.nama, info_presensi.jam_masuk as jam_masuk_kantor');
        $builder->join('pegawai', 'pegawai.id = presensi.id_pegawai');
        $builder->join('info_presensi', 'info_presensi.id = pegawai.info_presensi');
        $builder->where('MONTH(tanggal_masuk)', $filter_bulan);
        $builder->where('YEAR(tanggal_masuk)', $filter_tahun);
        return ($builder->get()->getResultArray());
    }

    public function rekap_presensi_pegawai()
    {
        $id_pegawai = session()->get('id_pegawai');
        $db      = \Config\Database::connect();
        $builder = $db->table('presensi');
        $builder->select('presensi.*, pegawai.nama, info_presensi.jam_masuk as jam_masuk_kantor');
        $builder->join('pegawai', 'pegawai.id = presensi.id_pegawai');
        $builder->join('info_presensi', 'info_presensi.id = pegawai.info_presensi');
        $builder->where('id_pegawai', $id_pegawai);
        return ($builder->get()->getResultArray());
    }

    public function rekap_presensi_pegawai_filter($filter_tanggal)
    {
        $id_pegawai = session()->get('id_pegawai');
        $db      = \Config\Database::connect();
        $builder = $db->table('presensi');
        $builder->select('presensi.*, pegawai.nama, info_presensi.jam_masuk as jam_masuk_kantor');
        $builder->join('pegawai', 'pegawai.id = presensi.id_pegawai');
        $builder->join('info_presensi', 'info_presensi.id = pegawai.info_presensi');
        $builder->where('id_pegawai', $id_pegawai);
        $builder->where('tanggal_masuk', $filter_tanggal);
        return ($builder->get()->getResultArray());
    }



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
}
