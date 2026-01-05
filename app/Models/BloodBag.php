<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodBag extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'bag_number',
        'blood_group',
        'volume',
        'collection_date',
        'expiry_date',
        'status', // Available, Reserved, Used, Expired
        'storage_location',
        'notes',
    ];

    protected $casts = [
        'collection_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function donor()
    {
        return $this->belongsTo(BloodDonor::class, 'donor_id');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'Available')
                     ->whereDate('expiry_date', '>', now());
    }

    public function getIsExpiredAttribute()
    {
        return $this->expiry_date < now();
    }
}
