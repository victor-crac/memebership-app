<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CompanyDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'document_type',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'description',
        'order',
    ];

    // Document Type Constants
    const TYPE_CERTIFICATE = 'certificate_of_incorporation';
    const TYPE_RENTAL_OR_DEED = 'rental_agreement_or_title_deed';
    const TYPE_TRADING_LICENSE = 'trading_license';
    const TYPE_STAFF_CV = 'staff_cv';
    const TYPE_MEMORANDUM = 'memorandum_and_articles';
    const TYPE_OFFICE_PHOTO = 'office_photo';
    const TYPE_SIGNAGE_PHOTO = 'signage_photo';
    const TYPE_WORKERS_COMP = 'workers_compensation';
    const TYPE_URA_TIN = 'ura_tin_certificate';
    const TYPE_UTB_LICENSE = 'utb_license';

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    // Helper Methods
    public function getFullPath()
    {
        return Storage::disk('public')->path($this->file_path);
    }

    public function getUrl()
    {
        return Storage::disk('public')->url($this->file_path);
    }

    public function getFileSizeFormatted()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function isImage()
    {
        return in_array(strtolower($this->file_type), ['jpg', 'jpeg', 'png', 'gif']);
    }

    public function isPdf()
    {
        return strtolower($this->file_type) === 'pdf';
    }

    // Delete file when model is deleted
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($document) {
            Storage::disk('public')->delete($document->file_path);
        });
    }
}