<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $primaryKey = 'cat_id';

    protected $guarded = [];

    public $timestamps = false;

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'cat_id', 'cat_id');
    }
}
