<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('weekly_digest')->default(false);
        });

        Schema::table('saved_artists', function (Blueprint $table) {
            $table->boolean('auto_mark')->default(true);
        });

        Schema::create('insight_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('lastfm_username', 100);
            $table->date('taken_on');
            $table->unsignedTinyInteger('top_ten_share');
            $table->unsignedTinyInteger('exploration_share')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'lastfm_username', 'taken_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insight_snapshots');
        Schema::table('saved_artists', function (Blueprint $table) {
            $table->dropColumn('auto_mark');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('weekly_digest');
        });
    }
};
