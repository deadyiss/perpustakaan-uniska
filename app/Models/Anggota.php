<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    protected $table      = 'tb_anggota';
    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
        'tgl_daftar',
    ];

    protected $casts = [
        'tgl_daftar' => 'date',
    ];

    public function buku(): HasMany
    {
        return $this->hasMany(Buku::class, 'id_anggota', 'id_anggota');
    }

    public function hasBukuDipinjam(): bool
    {
        return $this->buku()->where('status_pinjam', 'Dipinjam')->exists();
    }
}
