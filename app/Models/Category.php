<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'hourly_rate'];

    public function parkings()
    {
        return $this->hasMany(Parking::class);
    }
}
