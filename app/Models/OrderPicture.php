<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderPicture extends Model
{
    protected $primaryKey = null;

    protected $guarded = [];

    public $timestamps = false;

    public function picture(): BelongsTo
    {
        return $this->belongsTo(Picture::class, 'pic_id', 'pic_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function picture_size(): BelongsTo
    {
        return $this->belongsTo(PictureSize::class, 'pic_size_id', 'pic_size_id');
    }
}
