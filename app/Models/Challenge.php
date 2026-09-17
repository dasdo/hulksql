<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Challenge extends Model
{
    protected $fillable = [
        'module_id',
        'title',
        'instructions',
        'documentation',
        'expected_query',
        'difficulty',
        'order',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
