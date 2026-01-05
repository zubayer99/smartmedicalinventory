<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodDonor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'age',
        'gender',
        'blood_group',
        'contact',
        'email',
        'address',
        'last_donation_date',
    ];

    protected $casts = [
        'last_donation_date' => 'date',
    ];

    public function bloodBags()
    {
        return $this->hasMany(BloodBag::class, 'donor_id');
    }
}
