<?php
namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Z3d0X\FilamentFabricator\Facades\FilamentFabricator;

/**
 * Filament resource for managing global site settings.
 * Optimized with Sections to distinguish Legal System config from Footer UI.
 */
class SiteSettingResource extends Resource
{
    use Translatable;
    protected static ?string $model = SiteSetting::class;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'CMS';

    /**
     * Define the form schema with enhanced visual separation.
     * * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Shop operator details — legal identity printed on invoices.
                Section::make(__('site_setting.sections.company_identity'))
                    ->description(__('site_setting.sections.company_description'))
                    ->icon('heroicon-o-building-office-2')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Tabs::make('CompanyTabs')
                            ->persistTabInQueryString()
                            ->tabs([
                                Tab::make(__('site_setting.tabs.company_identity'))
                                    ->icon('heroicon-m-identification')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('company_name')
                                                ->label(__('site_setting.fields.company_name'))
                                                ->maxLength(255),

                                            TextInput::make('company_registration_number')
                                                ->label(__('site_setting.fields.company_registration_number'))
                                                ->helperText(__('site_setting.fields.company_registration_number_helper'))
                                                ->maxLength(32),
                                        ]),

                                        Grid::make(3)->schema([
                                            Toggle::make('is_vat_payer')
                                                ->label(__('site_setting.fields.is_vat_payer'))
                                                ->helperText(__('site_setting.fields.is_vat_payer_helper'))
                                                ->live()
                                                ->inline(false),

                                            TextInput::make('vat_number')
                                                ->label(__('site_setting.fields.vat_number'))
                                                ->helperText(__('site_setting.fields.vat_number_helper'))
                                                ->maxLength(32)
                                                ->columnSpan(2)
                                                ->required(fn (Get $get): bool => (bool) $get('is_vat_payer'))
                                                ->visible(fn (Get $get): bool => (bool) $get('is_vat_payer')),
                                        ]),
                                    ]),

                                Tab::make(__('site_setting.tabs.company_contact'))
                                    ->icon('heroicon-m-envelope')
                                    ->schema([
                                        Grid::make(3)->schema([
                                            TextInput::make('company_email')
                                                ->label(__('site_setting.fields.company_email'))
                                                ->email()
                                                ->maxLength(255),

                                            TextInput::make('company_phone')
                                                ->label(__('site_setting.fields.company_phone'))
                                                ->tel()
                                                ->maxLength(64),

                                            TextInput::make('company_website')
                                                ->label(__('site_setting.fields.company_website'))
                                                ->url()
                                                ->maxLength(255),
                                        ]),
                                    ]),

                                Tab::make(__('site_setting.tabs.company_address'))
                                    ->icon('heroicon-m-map-pin')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('company_line_one')
                                                ->label(__('site_setting.fields.company_line_one'))
                                                ->maxLength(255),

                                            TextInput::make('company_line_two')
                                                ->label(__('site_setting.fields.company_line_two'))
                                                ->maxLength(255),
                                        ]),
                                        Grid::make(3)->schema([
                                            TextInput::make('company_city')
                                                ->label(__('site_setting.fields.company_city'))
                                                ->maxLength(255),

                                            TextInput::make('company_postcode')
                                                ->label(__('site_setting.fields.company_postcode'))
                                                ->maxLength(32),

                                            TextInput::make('company_country')
                                                ->label(__('site_setting.fields.company_country'))
                                                ->maxLength(255),
                                        ]),
                                    ]),

                                Tab::make(__('site_setting.tabs.company_banking'))
                                    ->icon('heroicon-m-banknotes')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('bank_name')
                                                ->label(__('site_setting.fields.bank_name'))
                                                ->maxLength(255),

                                            TextInput::make('bank_account_number')
                                                ->label(__('site_setting.fields.bank_account_number'))
                                                ->maxLength(64),
                                        ]),
                                        Grid::make(2)->schema([
                                            TextInput::make('bank_iban')
                                                ->label(__('site_setting.fields.bank_iban'))
                                                ->maxLength(64),

                                            TextInput::make('bank_swift')
                                                ->label(__('site_setting.fields.bank_swift'))
                                                ->maxLength(32),
                                        ]),
                                    ]),
                            ]),
                    ]),

                // Legal pages used in the checkout / GDPR flow.
                Section::make(__('site_setting.sections.legal_identity'))
                    ->description(__('site_setting.sections.legal_description'))
                    ->collapsed()
                    ->icon('heroicon-o-shield-check')
                    ->collapsible()
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('terms_page_id')
                                ->label(__('site_setting.fields.terms_page'))
                                ->options(fn () => FilamentFabricator::getPageModel()::pluck('title', 'id'))
                                ->searchable()
                                ->nullable(),

                            Select::make('privacy_page_id')
                                ->label(__('site_setting.fields.privacy_page'))
                                ->options(fn () => FilamentFabricator::getPageModel()::pluck('title', 'id'))
                                ->searchable()
                                ->nullable(),

                            Select::make('gdpr_page_id')
                                ->label(__('site_setting.fields.gdpr_page'))
                                ->options(fn () => FilamentFabricator::getPageModel()::pluck('title', 'id'))
                                ->searchable()
                                ->nullable(),
                        ]),
                    ]),

                // Footer configuration — visual elements and navigation menus.
                Section::make(__('site_setting.sections.footer_config'))
                ->collapsed()
                    ->description(__('site_setting.sections.footer_description'))
                    ->icon('heroicon-o-table-cells')
                    ->schema([
                        Tabs::make('Footer Content')
                            ->persistTabInQueryString()
                            ->tabs([
                                // Tab: Branding
                                Tab::make(__('footer.tabs.general'))
                                    ->icon('heroicon-m-identification')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('footer_data.brand')
                                                ->label(__('footer.fields.brand'))
                                                ,
                                            TextInput::make('footer_data.brand_suffix')
                                                ->label(__('footer.fields.brand_suffix')),
                                        ]),
                                        Textarea::make('footer_data.description')
                                            ->label(__('footer.fields.description'))
                                            ->rows(3),
                                        TextInput::make('footer_data.copyright')
                                            ->label(__('footer.fields.copyright')),
                                    ]),

                                // Tab: Navigation
                                Tab::make(__('footer.tabs.navigation'))
                                    ->icon('heroicon-m-list-bullet')
                                    ->schema([
                                        Repeater::make('footer_data.menus')
                                            ->label(__('footer.fields.menus'))
                                            ->collapsible()
                                            ->collapsed()
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label(__('footer.fields.menu_title'))
                                                    ,

                                                Repeater::make('links')
                                                    ->label(__('footer.fields.links'))
                                                    ->collapsible()
                                                    ->collapsed()
                                                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                                                    ->schema([
                                                        TextInput::make('label'),
                                                        Select::make('type')
                                                            ->options([
                                                                'internal' => 'Internal Page',
                                                                'custom' => 'Custom URL',
                                                            ])
                                                            ->live()
                                                            ,
                                                        Select::make('page_id')
                                                            ->options(fn () => FilamentFabricator::getPageModel()::pluck('title', 'id'))
                                                            ->visible(fn (Get $get) => $get('type') === 'internal')
                                                            ,
                                                        TextInput::make('url')
                                                            ->visible(fn (Get $get) => $get('type') === 'custom')
                                                            ,
                                                    ])->columns(3),
                                            ]),
                                    ]),
                            ]),
                    ]),
            ])->columns(1);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}