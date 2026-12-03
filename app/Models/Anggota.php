<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggota';

    protected $fillable = ['nama', 'email', 'no_tlp'];

    const CREATED_AT = 'buat';
    const UPDATED_AT = 'ubah';

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'member_id');
    }
}
