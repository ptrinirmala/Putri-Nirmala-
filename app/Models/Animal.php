<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'species', 'gender', 'photo'];

    public function entries()
    {
        return $this->hasMany(AnimalEntry::class);
    }

    public function exits()
    {
        return $this->hasMany(AnimalExit::class);
    }
}

