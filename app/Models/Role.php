<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // biar bisa diisi lewat seeder
    protected $fillable = ['name'];

    // relasi ke user (opsional tapi bagus buat nanti)
    public function users()
    {
        return $this->hasMany(User::class);
    }
}