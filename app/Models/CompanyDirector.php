<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;



class CompanyDirector extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'full_name',
        'position',
        'email',
        'phone',
        'cv_document_id',
        'order',
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function cvDocument()
    {
        return $this->belongsTo(CompanyDocument::class, 'cv_document_id');
    }
}