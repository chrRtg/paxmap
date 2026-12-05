<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('discord_id', 32)->nullable()->unique();
        });

        $this->backfill();
    }

    /**
     * The former Discord login did not store the Discord ID, but it is part of
     * the avatar URL. IDs found on more than one account are left out.
     */
    public function backfill(): void
    {
        $ids = [];

        foreach (DB::table('users')->whereNotNull('social_avatar')->get(['id', 'social_avatar']) as $user) {
            if (preg_match('#^https://cdn\.discordapp\.com/avatars/(\d+)/#', $user->social_avatar, $matches)) {
                $ids[$matches[1]][] = $user->id;
            }
        }

        foreach ($ids as $discordId => $userIds) {
            if (count($userIds) === 1) {
                DB::table('users')->where('id', $userIds[0])->whereNull('discord_id')->update(['discord_id' => (string) $discordId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['discord_id']);
            $table->dropColumn('discord_id');
        });
    }
};
