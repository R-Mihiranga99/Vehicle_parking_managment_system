<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parking extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_number',
        'category_id',
        'entry_time',
        'exit_time',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'entry_time' => 'datetime',
        'exit_time' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Calculate parking duration in hours
    public function calculateDuration()
    {
        if (!$this->exit_time) {
            return 0;
        }

        $minutes = $this->entry_time->diffInMinutes($this->exit_time);
        $hours = $minutes / 60;

        // Minimum 1 hour charge
        if ($hours < 1) {
            return 1;
        }

        return ceil($hours); // Round up
    }

    // Calculate total amount
    public function calculateAmount()
    {
        $hours = $this->calculateDuration();
        return $hours * $this->category->hourly_rate;
    }
}
