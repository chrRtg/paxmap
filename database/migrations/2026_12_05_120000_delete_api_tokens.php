<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The map frontend signs in with the session cookie now. The tokens it used
     * before never expired and have been passed around in URLs.
     */
    public function up(): void
    {
        DB::table('personal_access_tokens')->delete();
    }

    public function down(): void
    {
        // deleted tokens cannot be restored
    }
};
