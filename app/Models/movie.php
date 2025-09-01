<?php

namespace App\Models;

use Carbon\Traits\Timestamp;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class movie extends Model
{
    use HasFactory;
     protected $table = 'movies';
    protected $primaryKey = 'mmid';

    // ✅ Mass assignable fields
    protected $fillable = [
        'title',
        'director',
        'releaseYear',
        'genre',
        'rating',
    ];
     public $timestamps = false; 
}
