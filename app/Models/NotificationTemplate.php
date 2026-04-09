<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'subject', 'content', 'content_ar', 'content_fr',
        'type', 'variables', 'is_default', 'is_active'
    ];

    protected $casts = [
        'variables' => 'array',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function getContentByLocale($locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        
        return match($locale) {
            'ar' => $this->content_ar ?? $this->content,
            'fr' => $this->content_fr ?? $this->content,
            default => $this->content,
        };
    }

    public function render($data = [])
    {
        $content = $this->content;
        foreach ($data as $key => $value) {
            $content = str_replace('{{' . $key . '}}', $value, $content);
        }
        return $content;
    }
}