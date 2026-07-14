<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Buku extends Model
{
    protected $table      = 'tb_buku';
    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'judul',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'stok',
        'status_pinjam',
        'id_anggota',
        'tgl_pinjam',
        'tgl_kembali',
    ];

    protected $casts = [
        'tgl_pinjam'  => 'date',
        'tgl_kembali' => 'date',
    ];

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }

    public function isTersedia(): bool
    {
        return $this->status_pinjam === 'Tersedia';
    }
}
