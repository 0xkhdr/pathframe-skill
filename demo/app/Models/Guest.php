<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    protected $fillable = ['token_hash'];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
