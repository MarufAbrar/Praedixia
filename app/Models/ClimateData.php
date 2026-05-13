<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClimateData extends Model
{
    use HasFactory;

    protected $fillable = [
        'region',
        'rainfall',
        'temperature',
        'flooding',
        'recorded_at',
    ];

    protected $casts = [
        'rainfall' => 'float',
        'temperature' => 'float',
        'flooding' => 'boolean',
        'recorded_at' => 'date',
    ];

    // Helper methods
    public function getFloodingStatusAttribute()
    {
        return $this->flooding ? 'High Risk' : 'Low Risk';
    }

    public function getRainfallLevelAttribute()
    {
        if ($this->rainfall >= 50) return 'Extreme';
        if ($this->rainfall >= 30) return 'High';
        if ($this->rainfall >= 15) return 'Moderate';
        return 'Low';
    }
    public static function getLatestForRegion($region)
    {
        return self::where('region', $region)
            ->orderBy('recorded_at', 'desc')
            ->first();
    }

    public static function getAverageForRegion($region, $days = 7)
    {
        $startDate = now()->subDays($days);

        return self::where('region', $region)
            ->where('recorded_at', '>=', $startDate)
            ->selectRaw('AVG(rainfall) as avg_rainfall, AVG(temperature) as avg_temperature')
            ->first();
    }
}
