<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationProvider extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'type', 'config', 'is_active', 'order'
    ];

    protected $casts = [
        'config' => 'array',
        'is_active' => 'boolean',
    ];

    public function getConfig($key = null)
    {
        if ($key) {
            return $this->config[$key] ?? null;
        }
        return $this->config;
    }

    public function isActive()
    {
        return $this->is_active;
    }
}