<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['role_name', 'permissions'];

    protected $casts = [
        'permissions' => 'array', // Tự động convert JSON <-> Array
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
