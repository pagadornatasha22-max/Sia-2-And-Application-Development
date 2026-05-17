<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'ingredients',
        'steps',
        'user_id',
    ];

    // relationship: each recipe belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}