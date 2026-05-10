<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration for site_settings with full translation support.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            // Legal page references changed to JSON to support Spatie Translatable
            // Example data: {"cs": 1, "en": 5, "pl": null}
            $table->json('terms_page_id')->nullable();
            $table->json('privacy_page_id')->nullable();
            $table->json('gdpr_page_id')->nullable();

            // Footer configuration stored as JSON
            $table->json('footer_data')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};