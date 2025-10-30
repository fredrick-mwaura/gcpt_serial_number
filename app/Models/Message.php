<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'title',
        'firstName',
        'lastName',
        'email',
        'phone',
        'city',
        'interest',
        'message',
        'is_read',
        'gdpr_consent'
    ];

    /**
     * Get the full name of the message sender.
     */
    public function getFullNameAttribute()
    {
        return trim("{$this->title} {$this->firstName} {$this->lastName}");
    }

    protected $casts = [
        'is_read' => 'boolean'
    ];
}
