<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'product_id',
        'created_by',
        'start_date',
        'end_date',
        'budget',
        'status',
        'target_audience',
        'channels',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
    ];

    /**
     * Get the product associated with this campaign
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user who created this campaign
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get leads for this campaign
     */
    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * Get performance data for this campaign
     */
    public function performance()
    {
        return $this->hasMany(CampaignPerformance::class);
    }

    /**
     * Get total leads count
     */
    public function getTotalLeadsAttribute()
    {
        return $this->leads()->count();
    }

    /**
     * Get qualified leads count
     */
    public function getQualifiedLeadsAttribute()
    {
        return $this->leads()->where('status', 'qualified')->count();
    }

    /**
     * Get converted leads count
     */
    public function getConvertedLeadsAttribute()
    {
        return $this->leads()->where('status', 'converted')->count();
    }

    /**
     * Calculate conversion rate
     */
    public function getConversionRateAttribute()
    {
        $total = $this->total_leads;
        if ($total == 0) return 0;
        return round(($this->converted_leads / $total) * 100, 2);
    }
}

