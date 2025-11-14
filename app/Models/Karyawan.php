<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';
    protected $primaryKey = 'id_karyawan';

    protected $fillable = [
        'id_jabatan',
        'id_rating',
        'id_user',
        'nama',
        'divisi',
        'alamat',
        'umur',
        'jenkel',
        'status'
    ];

    // Relationship: Karyawan belongs to Jabatan
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan');
    }

    // Relationship: Karyawan belongs to Rating
    public function rating()
    {
        return $this->belongsTo(Rating::class, 'id_rating', 'id_rating');
    }

    // Relationship: One karyawan has many gaji records
    public function gaji()
    {
        return $this->hasMany(Gaji::class, 'id_karyawan', 'id_karyawan');
    }

   public function karyawan()
    {
        return $this->hasOne(Karyawan::class, 'id_user', 'id');
    }

}