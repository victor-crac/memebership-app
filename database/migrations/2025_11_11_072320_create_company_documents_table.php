<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up()
    {
        Schema::create('company_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            
            // Document Info
            $table->enum('document_type', [
                'certificate_of_incorporation',
                'rental_agreement_or_title_deed',
                'trading_license',
                'staff_cv',
                'memorandum_and_articles',
                'office_photo',
                'signage_photo',
                'workers_compensation',
                'ura_tin_certificate',
                'utb_license',
            ]);
            
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type'); // pdf, jpg, png
            $table->integer('file_size'); // in bytes
            
            // Optional metadata
            $table->string('description')->nullable();
            $table->integer('order')->default(0); // for ordering multiple photos/CVs
            
            $table->timestamps();
            
            // Indexes
            $table->index(['company_id', 'document_type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('company_documents');
    }
};