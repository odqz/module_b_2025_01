<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $primaryKey = 'cust_id';

    protected $guarded = [];

    public $timestamps = false;

    public function event_accesses(): HasMany
    {
        return $this->hasMany(EventAccess::class, 'cust_id', 'cust_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_email', 'cust_email');
    }
}
