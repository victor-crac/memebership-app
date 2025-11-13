<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->enum('role', ['member', 'admin', 'reviewer'])
              ->default('member')
              ->after('email'); // positions it logically
        
        $table->enum('status', ['pending', 'active', 'rejected', 'inactive'])
              ->default('pending')
              ->after('role');
        
        $table->text('rejection_reason')
              ->nullable()
              ->after('status');
        
        // Optional: Add an index for filtering by status/role
        $table->index(['status', 'role']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
             $table->dropIndex(['status', 'role']); // Drop index first if added
             $table->dropColumn(['role', 'status', 'rejection_reason']);
            //
        });
    }
};
