<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds supplier (shop operator) identity, address and banking details
 * to the site_settings singleton table. These values are used in the
 * header of generated invoices and across legal B2B documents.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            // Legal identity of the shop operator.
            $table->string('company_name')->nullable()->after('footer_data');
            $table->string('company_registration_number')->nullable()->after('company_name');
            $table->string('vat_number')->nullable()->after('company_registration_number');
            $table->boolean('is_vat_payer')->default(false)->after('vat_number');

            // Contact details.
            $table->string('company_email')->nullable()->after('is_vat_payer');
            $table->string('company_phone')->nullable()->after('company_email');
            $table->string('company_website')->nullable()->after('company_phone');

            // Registered seat / billing address of the shop operator.
            $table->string('company_line_one')->nullable()->after('company_website');
            $table->string('company_line_two')->nullable()->after('company_line_one');
            $table->string('company_city')->nullable()->after('company_line_two');
            $table->string('company_postcode')->nullable()->after('company_city');
            $table->string('company_country')->nullable()->after('company_postcode');

            // Banking details used for invoices (domestic + IBAN for EU).
            $table->string('bank_name')->nullable()->after('company_country');
            $table->string('bank_account_number')->nullable()->after('bank_name');
            $table->string('bank_iban')->nullable()->after('bank_account_number');
            $table->string('bank_swift')->nullable()->after('bank_iban');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'company_name',
                'company_registration_number',
                'vat_number',
                'is_vat_payer',
                'company_email',
                'company_phone',
                'company_website',
                'company_line_one',
                'company_line_two',
                'company_city',
                'company_postcode',
                'company_country',
                'bank_name',
                'bank_account_number',
                'bank_iban',
                'bank_swift',
            ]);
        });
    }
};
