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
        Schema::table('games', function (Blueprint $table) {
            $table->string('japanese_title')->nullable()->after('title');
        });

        Schema::table('releases', function (Blueprint $table) {
            $table->string('japanese_title')->nullable()->after('alternate_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dropColumn('japanese_title');
        });

        Schema::table('releases', function (Blueprint $table) {
            $table->dropColumn('japanese_title');
        });
    }
};
