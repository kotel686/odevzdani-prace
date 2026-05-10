<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Admin relation manager showing the business-identity data stored on the
 * customer's saved addresses (IČO, DIČ, VAT payer status, …).
 *
 * Lunar's built-in Addresses relation manager does not surface these
 * fields, so this read-only table complements the standard view and lets
 * admins audit / correct the information used on B2B invoices.
 */
class BusinessAddressesRelationManager extends RelationManager
{
    /**
     * The Eloquent relationship name on the Customer model.
     *
     * @var string
     */
    protected static string $relationship = 'addresses';

    /**
     * The title displayed on the relation manager tab.
     *
     * @param  mixed  $ownerRecord
     */
    public static function getTitle($ownerRecord, string $pageClass): string
    {
        return __('admin_business_addresses.tab_title');
    }

    /**
     * Configure the edit form exposing only business-identity fields.
     *
     * @param  Form  $form  The Filament form instance.
     */
    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('company_name')
                ->label(__('admin_business_addresses.fields.company_name'))
                ->maxLength(255),

            Toggle::make('is_business')
                ->label(__('admin_business_addresses.fields.is_business'))
                ->live(),

            TextInput::make('company_registration_number')
                ->label(__('admin_business_addresses.fields.company_registration_number'))
                ->maxLength(32),

            Toggle::make('is_vat_payer')
                ->label(__('admin_business_addresses.fields.is_vat_payer'))
                ->live(),

            TextInput::make('vat_number')
                ->label(__('admin_business_addresses.fields.vat_number'))
                ->maxLength(32),
        ]);
    }

    /**
     * Configure the addresses table with business-identity columns.
     *
     * @param  Table  $table  The Filament table instance.
     */
    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('company_name')
            ->columns([
                TextColumn::make('company_name')
                    ->label(__('admin_business_addresses.fields.company_name'))
                    ->placeholder('—')
                    ->searchable(),

                IconColumn::make('is_business')
                    ->label(__('admin_business_addresses.fields.is_business'))
                    ->boolean(),

                TextColumn::make('company_registration_number')
                    ->label(__('admin_business_addresses.fields.company_registration_number'))
                    ->placeholder('—')
                    ->searchable(),

                TextColumn::make('vat_number')
                    ->label(__('admin_business_addresses.fields.vat_number'))
                    ->placeholder('—')
                    ->searchable(),

                IconColumn::make('is_vat_payer')
                    ->label(__('admin_business_addresses.fields.is_vat_payer'))
                    ->boolean(),

                TextColumn::make('country.name')
                    ->label(__('admin_business_addresses.fields.country')),
            ])
            ->emptyStateHeading(__('admin_business_addresses.empty.heading'))
            ->emptyStateDescription(__('admin_business_addresses.empty.description'));
    }
}
