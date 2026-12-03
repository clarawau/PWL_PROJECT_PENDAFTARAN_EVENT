<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'category_id', 'title', 'description', 'date', 'end_date', // <-- tambahkan 'end_date' di sini untuk atur waktu event
        'location', 'quota', 'poster', 'status',
    ];

    protected $casts = [
        'date' => 'datetime',
        'end_date' => 'datetime', // <-- tambahkan baris ini
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}