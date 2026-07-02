<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message',
        'locale', 'service_type', 'ip_address', 'user_agent',
        'is_read', 'read_at', 'admin_notes',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function markAsRead(): void
    {
        $this->update(['is_read' => true, 'read_at' => now()]);
    }

    public function scopeUnread($query) { return $query->where('is_read', false); }
    public function scopeRecent($query) { return $query->orderByDesc('created_at'); }
}
