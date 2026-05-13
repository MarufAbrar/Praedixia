<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'location',
        'disease',
        'risk_level',
        'status',
        'triggering_reports',
        'ai_reasoning',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'triggering_reports' => 'array',
        'verified_at' => 'datetime',
    ];

    // Relationships
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getRiskColorAttribute()
    {
        return match($this->risk_level) {
            'high' => 'red',
            'medium' => 'yellow',
            'low' => 'green',
            default => 'gray',
        };
    }

    public function getRiskIconAttribute()
    {
        return match($this->risk_level) {
            'high' => '🔴',
            'medium' => '🟡',
            'low' => '🟢',
            default => '⚪',
        };
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    public function scopeHighRisk($query)
    {
        return $query->where('risk_level', 'high');
    }
}
