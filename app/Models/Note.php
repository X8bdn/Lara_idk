<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    use HasFactory;

    public const STATES = ['pending', 'in_progress', 'done'];

    protected $fillable = ['user_id', 'description', 'state'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
