<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    protected $fillable = [
        'nama_peminjam',
        'email',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_kembali',
    ];
}


