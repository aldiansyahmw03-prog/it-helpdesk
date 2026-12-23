<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Remove the accidental employee record created during earlier login testing.
        DB::table('users')
            ->whereNull('username')
            ->where('role', 'employee')
            ->delete();
    }

    public function down(): void
    {
        // This cleanup is intentionally not reversible.
    }
};
