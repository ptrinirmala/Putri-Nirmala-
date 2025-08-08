<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AnimalEntry extends Model
{
    use HasFactory;

    protected $fillable = [
    'animal_id',
    'entry_date',
    'origin',
    'jumlah',
    'condition',
    'notes',
];


    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }
    public function activityLogs()
    {
    return $this->morphMany(ActivityLog::class, 'loggable');
    }

}

