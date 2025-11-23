<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'pan_number',
        'reg_number_80g',
        'upi_id',
        'bank_details',
        'website',
        'footer_text',
        'logo_path',
        'qr_path',
        'is_deleted',
    ];

    protected $casts = [
        'is_deleted' => 'boolean',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'organization_user', 'org_id', 'user_id');
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'org_id');
    }
}
