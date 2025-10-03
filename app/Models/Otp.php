<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Otp extends Model
{
    protected $fillable = [
        'user_id',
        'email',
        'type',
        'otp',
        'old_password_hash',
        'expires_at',
        'is_used',
        'used_at',
        'ip_address',
        'user_agent'
    ];
    
    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'is_used' => 'boolean'
    ];
    
    protected $hidden = [
        'old_password_hash'
    ];
    
    // ---------------------------------Relation Ship
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    // --------------------------------Bussiness Logic Method 
    
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }
    
    public function isValid(): bool
    {
        return !$this->is_used && !$this->isExpired();
    }
    
    public function markAsUsed(?string $ipAddress = null, ?string $userAgent = null): void
    {
        $this->update([
            'is_used' => true,
            'used_at' => now(),
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent
        ]);
    }
    
    // ------------------------------------Query Scopes 
    
    public function scopeValid($query)
    {
        return $query->where('is_used', false)
                    ->where('expires_at', '>', now());
    }
    
    public function scopeForEmail($query, string $email)
    {
        return $query->where('email', $email);
    }
    
    public function scopeForType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
