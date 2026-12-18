<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        // Store / Shop Identity
        'shop_name',
        'slug',
        'tagline',
        'description',
        'logo',
        'banner',

        // Contact Information
        'contact_name',
        'email',
        'phone',

        // Social / Location Links
        'Facebook',
        'twitter',
        'google_plus',
        'linkedin',

        // Business & Legal Verification
        'business_type',
        'registration_number',
        'tax_id',
        'nid_or_id_document',
        'is_verified',
        'verified_at',

        // Financial, Payout & Commission
        'commission_rate',
        'balance',
        'payout_method',
        'bank_name',
        'account_holder_name',
        'account_number',
        'routing_number',

        // Status & Moderation
        'status',
        'rejection_reason',
        'is_featured',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
            'commission_rate' => 'decimal:2',
            'balance' => 'decimal:2',
            'is_featured' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }
}