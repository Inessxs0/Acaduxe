<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'notification_id', 'user_id', 'channel', 'recipient',
        'status', 'error_message', 'metadata', 'delivered_at', 'opened_at'
    ];

    protected $casts = [
        'metadata' => 'array',
        'delivered_at' => 'datetime',
        'opened_at' => 'datetime',
    ];

    public function notification()
    {
        return $this->belongsTo(Notification::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function markAsDelivered()
    {
        $this->update(['status' => 'delivered', 'delivered_at' => now()]);
    }

    public function markAsFailed($error)
    {
        $this->update(['status' => 'failed', 'error_message' => $error]);
    }

    public function markAsOpened()
    {
        $this->update(['status' => 'opened', 'opened_at' => now()]);
    }
}