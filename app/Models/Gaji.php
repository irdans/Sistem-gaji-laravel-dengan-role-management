<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    use HasFactory;

    protected $table = 'gaji';
    protected $primaryKey = 'id_gaji';
    public $timestamps = true;

    protected $fillable = [
        'id_karyawan',
        'id_lembur',
        'periode',
        'lama_lembur',
        'total_lembur',
        'total_bonus',
        'total_tunjangan',
        'total_pendapatan',
        'status', 
        'diserahkan_at',
    ];

    protected $dates = [
        'periode'
    ];

     protected $casts = [
        'diserahkan_at' => 'datetime',
    ];

    // Relationship: Gaji belongs to Karyawan
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }

    // Relationship: Gaji belongs to Lembur
    public function lembur()
    {
        return $this->belongsTo(Lembur::class, 'id_lembur', 'id_lembur');
    }

     // 👇 HELPER METHODS untuk status
    public function isSudahDiserahkan()
    {
        return $this->status === 'sudah_diserahkan';
    }

    public function isBelumDiserahkan()
    {
        return $this->status === 'belum_diserahkan';
    }

    // Scope untuk filter
    public function scopeSudahDiserahkan($query)
    {
        return $query->where('status', 'sudah_diserahkan');
    }

    public function scopeBelumDiserahkan($query)
    {
        return $query->where('status', 'belum_diserahkan');
    }
}