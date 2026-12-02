<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Picture extends Model
{
    protected $primaryKey = 'pic_id';

    protected $guarded = [];

    public $timestamps = false;

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }

    public function order_pictures(): HasMany
    {
        return $this->hasMany(OrderPicture::class, 'pic_id', 'pic_id');
    }
}
