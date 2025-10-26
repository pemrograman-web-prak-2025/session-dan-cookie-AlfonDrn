<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Workout extends Model
{
    protected $fillable = ['user_id','workout_date','type','duration','intensity','notes'];
    public $timestamps = true;
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
