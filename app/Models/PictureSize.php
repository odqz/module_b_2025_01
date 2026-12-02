<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PictureSize extends Model
{
    protected $primaryKey = 'pic_size_id';

    protected $guarded = [];

    public $timestamps = false;

    public function order_pictures(): HasMany
    {
        return $this->hasMany(OrderPicture::class, 'pic_size_id', 'pic_size_id');
    }
}
