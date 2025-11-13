<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Basic Info
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('physical_address');
            $table->string('website')->nullable();
            $table->string('email');
            $table->string('phone');
            
            // Status & Approval
            $table->enum('status', ['pending', 'active', 'rejected', 'inactive'])
                  ->default('pending');
            $table->text('rejection_reason')->nullable();
            
            // Timestamps
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            
            $table->timestamps();
            
            // Indexes
            $table->index('status');
            $table->index('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('companies');
    }
};