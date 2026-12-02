<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $primaryKey = 'event_id';

    protected $guarded = [];

    public $timestamps = false;

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'cat_id', 'cat_id');
    }

    public function pictures(): HasMany
    {
        return $this->hasMany(Picture::class, 'event_id', 'event_id');
    }

    public function event_accesses(): HasMany
    {
        return $this->hasMany(EventAccess::class, 'event_id', 'event_id');
    }
}
