<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'action', 'method', 'path', 'ip_address',
        'user_agent', 'old_data', 'new_data', 'metadata'
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
        'metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function log($action, $oldData = null, $newData = null, $metadata = [])
    {
        return self::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'method' => request()->method(),
            'path' => request()->path(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'old_data' => $oldData,
            'new_data' => $newData,
            'metadata' => $metadata,
        ]);
    }
}