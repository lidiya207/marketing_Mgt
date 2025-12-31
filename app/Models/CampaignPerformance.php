<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignPerformance extends Model
{
    use HasFactory;

    protected $table = 'campaign_performance';

    protected $fillable = [
        'campaign_id',
        'date',
        'impressions',
        'clicks',
        'conversions',
        'cost',
        'revenue',
    ];

    protected $casts = [
        'date' => 'date',
        'cost' => 'decimal:2',
        'revenue' => 'decimal:2',
    ];

    /**
     * Get the campaign this performance data belongs to
     */
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    /**
     * Calculate CTR (Click-Through Rate)
     */
    public function getCtrAttribute()
    {
        if ($this->impressions == 0) return 0;
        return round(($this->clicks / $this->impressions) * 100, 2);
    }

    /**
     * Calculate conversion rate
     */
    public function getConversionRateAttribute()
    {
        if ($this->clicks == 0) return 0;
        return round(($this->conversions / $this->clicks) * 100, 2);
    }

    /**
     * Calculate ROI
     */
    public function getRoiAttribute()
    {
        if ($this->cost == 0) return 0;
        return round((($this->revenue - $this->cost) / $this->cost) * 100, 2);
    }
}

