<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'community_id',
        'type',
        'notifiable_id',
        'notifiable_type',
        'data',
        'read_at'
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];

    // Relationship with the user who receives the notification
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with the community where the notification was generated
    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    // Polymorphic relationship with the entity that generated the notification
    public function notifiable()
    {
        return $this->morphTo();
    }

    // Scope to get unread notifications
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    // Mark notification as read
    public function markAsRead()
    {
        $this->update(['read_at' => now()]);
    }
}
