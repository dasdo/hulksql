<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = [
        'title',
        'description',
        'order',
    ];

    public function challenges()
    {
        return $this->hasMany(Challenge::class);
    }
}
