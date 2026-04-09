<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'message', 'type', 'target', 'target_users', 'filters',
        'image_url', 'action_url', 'scheduled_at', 'sent_at',
        'total_sent', 'total_delivered', 'total_failed', 'total_opened',
        'status', 'created_by'
    ];

    protected $casts = [
        'target_users' => 'array',
        'filters' => 'array',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function logs()
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function markAsSent()
    {
        $this->update(['status' => 'sent', 'sent_at' => now()]);
    }

    public function markAsProcessing()
    {
        $this->update(['status' => 'processing']);
    }

    public function markAsFailed()
    {
        $this->update(['status' => 'failed']);
    }
    
}