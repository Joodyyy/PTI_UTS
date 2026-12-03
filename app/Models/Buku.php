<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = ['tittle', 'author', 'kategori', 'stok'];

    const CREATED_AT = 'buat';
    const UPDATED_AT = 'ubah';

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'book_id');
    }
}
