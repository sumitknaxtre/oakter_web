<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dealers', function (Blueprint $table) {
            $table->boolean('has_instagram')->default(false)->after('instagram_url');
            $table->boolean('has_youtube')->default(false)->after('youtube_url');
            $table->boolean('has_website')->default(false)->after('website_url');
            $table->boolean('has_location')->default(false)->after('map_url');
        });
    }

    public function down(): void
    {
        Schema::table('dealers', function (Blueprint $table) {
            $table->dropColumn([
                'has_instagram',
                'has_youtube',
                'has_website',
                'has_location',
            ]);
        });
    }
};
