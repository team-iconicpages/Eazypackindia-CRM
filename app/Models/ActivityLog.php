<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_role',
        'user_name',
        'action',
        'model_type',
        'model_id',
        'description',
        'metadata',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function model()
    {
        return $this->morphTo('model', 'model_type', 'model_id');
    }

    /**
     * Get device type from user agent
     */
    public function getDeviceTypeAttribute()
    {
        if (empty($this->user_agent)) {
            return 'Unknown';
        }

        $userAgent = strtolower($this->user_agent);

        // Mobile devices
        if (preg_match('/(android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini|mobile|tablet)/i', $userAgent)) {
            if (preg_match('/(tablet|ipad|playbook|silk)/i', $userAgent)) {
                return 'Tablet';
            }
            return 'Mobile';
        }

        // Desktop browsers
        if (preg_match('/(windows|macintosh|linux|x11)/i', $userAgent)) {
            return 'Desktop';
        }

        return 'Unknown';
    }

    /**
     * Get browser name from user agent
     */
    public function getBrowserNameAttribute()
    {
        if (empty($this->user_agent)) {
            return 'Unknown';
        }

        $userAgent = $this->user_agent;

        if (preg_match('/MSIE|Trident/i', $userAgent)) {
            return 'Internet Explorer';
        } elseif (preg_match('/Edge/i', $userAgent)) {
            return 'Microsoft Edge';
        } elseif (preg_match('/Chrome/i', $userAgent)) {
            return 'Chrome';
        } elseif (preg_match('/Safari/i', $userAgent) && !preg_match('/Chrome/i', $userAgent)) {
            return 'Safari';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            return 'Firefox';
        } elseif (preg_match('/Opera|OPR/i', $userAgent)) {
            return 'Opera';
        }

        return 'Unknown';
    }
}
