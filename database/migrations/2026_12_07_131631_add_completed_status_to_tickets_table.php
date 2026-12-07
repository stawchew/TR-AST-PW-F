<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('pending', 'verified', 'completed', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending'");
        } else {
            Schema::table('tickets', function (Blueprint $table) {
                $table->enum('status', ['pending', 'verified', 'completed', 'rejected', 'cancelled'])->default('pending')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('pending', 'verified', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending'");
        } else {
            Schema::table('tickets', function (Blueprint $table) {
                $table->enum('status', ['pending', 'verified', 'rejected', 'cancelled'])->default('pending')->change();
            });
        }
    }
};
