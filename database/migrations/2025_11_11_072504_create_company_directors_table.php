<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('company_directors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            
            $table->string('full_name');
            $table->string('position')->nullable(); // CEO, Director, etc.
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            
            // Optional: Link to their CV document
            $table->foreignId('cv_document_id')->nullable()
                  ->constrained('company_documents')
                  ->onDelete('set null');
            
            $table->integer('order')->default(0); // for ordering
            $table->timestamps();
            
            // Indexes
            $table->index('company_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('company_directors');
    }
};