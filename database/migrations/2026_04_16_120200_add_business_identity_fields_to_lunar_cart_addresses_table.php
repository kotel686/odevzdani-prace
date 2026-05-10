<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds business-identity fields to Lunar cart addresses so the values are
 * captured during the checkout flow and can be persisted on the order.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('lunar_cart_addresses', function (Blueprint $table) {
            $table->boolean('is_business')->default(false)->after('company_name');
            $table->string('company_registration_number', 32)->nullable()->after('is_business');
            $table->string('vat_number', 32)->nullable()->after('company_registration_number');
            $table->boolean('is_vat_payer')->default(false)->after('vat_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lunar_cart_addresses', function (Blueprint $table) {
            $table->dropColumn([
                'is_business',
                'company_registration_number',
                'vat_number',
                'is_vat_payer',
            ]);
        });
    }
};
