<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'user';

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password'];

    const CREATED_AT = 'buat';
    const UPDATED_AT = 'ubah';

    public $rememberTokenName = false;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
