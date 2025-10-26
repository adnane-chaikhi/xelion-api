<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

 
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        
    ];
 // ✅ Relationships
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

  // ✅ Relationship: A user can have many installations (many-to-many)
    public function installations()
    {
        return $this->belongsToMany(Installation::class, 'installation_user')
                    ->withTimestamps();
    }
    protected $hidden = [
        'password',
        'remember_token',
    ];

 
}
