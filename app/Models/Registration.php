<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{   
    //pembuatan status konfirmasi untuk user
    public const STATUSES = [
        'pending',
        'approved',
        'rejected'
    ];
    protected $fillable = ['user_id', 'event_id', 'registered_at', 'status'];
    protected $casts = [
    'registered_at' => 'datetime',
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function event()
{
    return $this->belongsTo(Event::class);
}
}
