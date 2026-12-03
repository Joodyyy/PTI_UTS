<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = ['member_id', 'book_id', 'peminjaman', 'status'];

    const CREATED_AT = 'buat';
    const UPDATED_AT = 'ubah';

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'member_id');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'book_id');
    }
}
