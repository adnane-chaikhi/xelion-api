<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Installation extends Model  
{
    //
  protected $fillable = [
    'name',
    'location',
    'capacity',
    'status',
    'installed_at',
];



 public function clients() {
    return $this->belongsToMany(User::class, 'installation_user')->withTimestamps();
}

}