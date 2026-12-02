<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhraseDrill extends Model
{
    protected $table = 'phrase_drills';

    protected $fillable = ['phrase', 'language', 'attempt', 'accepted'];

    protected $casts = ['accepted' => 'boolean'];
}
