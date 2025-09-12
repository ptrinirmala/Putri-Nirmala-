<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnimalExit extends Model
{
    use HasFactory;

    protected $fillable = [
        'animal_id',
        'exit_date',
        'destination',
        'keterangan',
        'documentation',
        'jumlah',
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
