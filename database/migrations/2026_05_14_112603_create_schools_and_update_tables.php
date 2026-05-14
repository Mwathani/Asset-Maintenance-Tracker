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
        // We skip Schema::create('schools') because it was already created 
        // by the previous migration file in your sequence.

        Schema::table('users', function (Blueprint $table) {
            // Adding school_id to users to link teachers to their schools
            $table->foreignId('school_id')->nullable()->constrained()->onDelete('set null');
            $table->boolean('is_subcounty_admin')->default(false);
        });

        Schema::table('devices', function (Blueprint $table) {
            // Adding school_id to devices to ensure one school cannot see another's assets
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn('school_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn(['school_id', 'is_subcounty_admin']);
        });
        
        // Note: We don't drop 'schools' here because it's managed 
        // by its own dedicated migration file.
    }
};