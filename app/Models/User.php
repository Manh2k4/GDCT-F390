<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'username',
        'password',
        'full_name',
        'military_id',
        'unit_id',
        'role_id',
        'status',
        'last_login'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'last_login' => 'datetime',
    ];

    // Relationships
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    public function progress()
    {
        return $this->hasMany(LearningProgress::class);
    }
    public function submissions()
    {
        return $this->hasMany(QuizSubmission::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'ACTIVE');
    }

    public function scopeSearch($query, $keyword)
    {
        return $query->where('full_name', 'LIKE', "%$keyword%")
            ->orWhere('military_id', 'LIKE', "%$keyword%");
    }
    // app/Models/User.php

    public function isAdmin()
    {
        return $this->role && $this->role->role_name === 'ADMIN';
    }

    public function isCanBo()
    {
        return $this->role && $this->role->role_name === 'CANBO';
    }

    public function isChienSi()
    {
        return $this->role && $this->role->role_name === 'CHIEN_SI';
    }
}
