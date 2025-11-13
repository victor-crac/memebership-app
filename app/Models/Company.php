<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'physical_address',
        'website',
        'email',
        'phone',
        'status',
        'rejection_reason',
        'submitted_at',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    // Status Constants
    const STATUS_PENDING = 'pending';
    const STATUS_ACTIVE = 'active';
    const STATUS_REJECTED = 'rejected';
    const STATUS_INACTIVE = 'inactive';

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function documents()
    {
        return $this->hasMany(CompanyDocument::class);
    }

    public function directors()
    {
        return $this->hasMany(CompanyDirector::class)->orderBy('order');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Helper Methods
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isActive()
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    // Get specific document types
    public function getDocumentsByType($type)
    {
        return $this->documents()->where('document_type', $type)->get();
    }

    public function hasRequiredDocuments()
    {
        $required = [
            'certificate_of_incorporation',
            'rental_agreement_or_title_deed',
            'trading_license',
            'memorandum_and_articles',
            'ura_tin_certificate',
            'utb_license',
        ];

        foreach ($required as $type) {
            if (!$this->documents()->where('document_type', $type)->exists()) {
                return false;
            }
        }

        // Check for at least 2 CVs
        if ($this->documents()->where('document_type', 'staff_cv')->count() < 2) {
            return false;
        }

        // Check for at least 1 office photo and 1 signage photo
        if (!$this->documents()->where('document_type', 'office_photo')->exists()) {
            return false;
        }

        if (!$this->documents()->where('document_type', 'signage_photo')->exists()) {
            return false;
        }

        return true;
    }
}