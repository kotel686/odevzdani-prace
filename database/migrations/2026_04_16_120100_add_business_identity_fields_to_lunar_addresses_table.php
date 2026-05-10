<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds business-identity fields to Lunar's stored customer addresses.
 *
 * - is_business:                  whether the address represents a company
 * - company_registration_number:  national company ID (e.g. CZ IČO, PL REGON, DE HRB)
 * - vat_number:                   EU VAT ID (e.g. CZ12345678, DE123456789)
 * - is_vat_payer:                 flag whether the company is VAT-registered
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('lunar_addresses', function (Blueprint $table) {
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
        Schema::table('lunar_addresses', function (Blueprint $table) {
            $table->dropColumn([
                'is_business',
                'company_registration_number',
                'vat_number',
                'is_vat_payer',
            ]);
        });
    }
};
