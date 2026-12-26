<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'company', 'service',
        'budget', 'message', 'status', 'source', 'ip_address',
    ];

    public function scopeUnread($query)
    {
        return $query->where('status', 'new');
    }
}
