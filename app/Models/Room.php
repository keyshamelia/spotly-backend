<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    // ini wajib ada biar bisa mass assignment
    protected $fillable = [
        'category_id',
        'name', 
        'description',
        'image_url',
        'location',
        'status',
        'price_daily', 
        'price_monthly', 
        'price_yearly'];
}

