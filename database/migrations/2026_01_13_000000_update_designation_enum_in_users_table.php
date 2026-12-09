<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Option 1: Convert to string (Most flexible)
        // Option 2: Update ENUM (Stricter)

        // We will convert to VARCHAR(50) to allow flexibility and avoid future ENUM issues
        if (DB::getDriverName() === 'mysql') { DB::statement("ALTER TABLE users MODIFY COLUMN designation VARCHAR(50) NOT NULL"); }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Nothing to revert on SQLite
    }
};
