<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CampaignBannerResource\Pages;
use App\Models\CampaignBanner;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Lunar\DiscountTypes\AmountOff;
use Lunar\Models\Discount;

/**
 * Class CampaignBannerResource
 *
 * Filament resource for managing Campaign Banners. It maps active Lunar
 * discount coupons to the promo_code column and allows on-the-fly creation
 * of new discount codes.
 */
class CampaignBannerResource extends Resource
{
    /**
     * The model the resource corresponds to.
     */
    protected static ?string $model = CampaignBanner::class;

    /**
     * The standard navigation icon for the resource.
     */
    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    /**
     * Get the navigation group for the resource.
     */
    public static function getNavigationGroup(): ?string
    {
        return __('campaign_banner.navigation_group');
    }

    /**
     * Get the localized label for the model.
     */
    public static function getModelLabel(): string
    {
        return __('campaign_banner.model_label');
    }

    /**
     * Get the localized plural label for the model.
     */
    public static function getPluralModelLabel(): string
    {
        return __('campaign_banner.plural_model_label');
    }

    /**
     * Define the form schema for the resource.
     *
     * @param  Form  $form  The form instance.
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->schema([
                    Toggle::make('is_active')
                        ->label(__('campaign_banner.form.is_active'))
                        ->helperText(__('campaign_banner.form.is_active_helper'))
                        ->default(true),

                    TextInput::make('title')
                        ->label(__('campaign_banner.form.title'))
                        ->required()
                        ->columnSpanFull(),

                    /**
                     * Select field for the promo code, including a modal form
                     * to create a new Lunar discount on the fly if it doesn't exist.
                     */
                    Select::make('promo_code')
                        ->label(__('campaign_banner.form.discount'))
                        ->options(function () {
                            return Discount::whereNotNull('coupon')
                                ->where(function ($query) {
                                    $query->where('ends_at', '>', now())
                                        ->orWhereNull('ends_at');
                                })
                                ->pluck('name', 'coupon');
                        })
                        ->searchable()
                        ->placeholder(__('campaign_banner.form.discount_placeholder'))
                        ->helperText(__('campaign_banner.form.discount_helper'))
                        ->createOptionForm([
                            TextInput::make('name')
                                ->label(__('campaign_banner.form.discount_name'))
                                ->placeholder(__('campaign_banner.form.discount_name_placeholder'))
                                ->required(),
                            TextInput::make('coupon')
                                ->label(__('campaign_banner.form.coupon_code'))
                                ->placeholder(__('campaign_banner.form.coupon_code_placeholder'))
                                ->required()
                                ->unique(Discount::class, 'coupon'),
                            TextInput::make('percentage')
                                ->label(__('campaign_banner.form.percentage_off'))
                                ->numeric()
                                ->required()
                                ->minValue(1)
                                ->maxValue(100),
                            DateTimePicker::make('starts_at')
                                ->label(__('campaign_banner.form.starts_at'))
                                ->default(now())
                                ->required(),
                            DateTimePicker::make('ends_at')
                                ->label(__('campaign_banner.form.ends_at'))
                                ->required(),

                        ])
                        ->createOptionUsing(function (array $data, Set $set): string {
                            /**
                             * Create the Lunar discount programmatically using
                             * the AmountOff discount type.
                             *
                             * * @var Discount $discount
                             */
                            $discount = Discount::create([
                                'name' => $data['name'],
                                'handle' => Str::slug($data['name'].'-'.time()),
                                'coupon' => $data['coupon'],
                                'type' => AmountOff::class,
                                'data' => [
                                    'fixed_value' => false,
                                    'percentage' => (int) $data['percentage'],
                                    'min_prices' => [],
                                ],
                                'starts_at' => $data['starts_at'],
                                'ends_at' => $data['ends_at'] ?? null,
                            ]);

                            $set('starts_at', $discount->starts_at);
                            $set('ends_at', $discount->ends_at);

                            return $discount->coupon;
                        })
                        ->live()
                        ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                            if (! $state) {
                                $set('starts_at', null);
                                $set('ends_at', null);

                                return;
                            }
                            $discount = Discount::where('coupon', $state)->first();
                            if ($discount) {
                                $set('starts_at', $discount->starts_at);
                                $set('ends_at', $discount->ends_at);
                            }
                        }),

                    Grid::make(2)->schema([
                        DateTimePicker::make('starts_at')
                            ->label(__('campaign_banner.form.starts_at'))
                            ->readOnly(),
                        DateTimePicker::make('ends_at')
                            ->label(__('campaign_banner.form.ends_at'))
                            ->readOnly()
                            ->required(),
                    ]),

                    Grid::make(2)->schema([
                        ColorPicker::make('background_color')
                            ->label(__('campaign_banner.form.background_color'))
                            ->default('#000000')
                            ->required(),
                        ColorPicker::make('text_color')
                            ->label(__('campaign_banner.form.text_color'))
                            ->default('#ffffff')
                            ->required(),
                    ]),
                ]),
            ]);
    }

    /**
     * Define the table columns and actions for the resource.
     *
     * @param  Table  $table  The table instance.
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(__('campaign_banner.table.title'))
                    ->searchable()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label(__('campaign_banner.table.is_active'))
                    ->boolean()
                    ->sortable(),

                TextColumn::make('promo_code')
                    ->label(__('campaign_banner.table.discount'))
                    ->sortable()
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('starts_at')
                    ->label(__('campaign_banner.table.starts_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('ends_at')
                    ->label(__('campaign_banner.table.ends_at'))
                    ->dateTime()
                    ->sortable(),

                ColorColumn::make('background_color')
                    ->label(__('campaign_banner.table.background_color'))
                    ->toggleable(isToggledHiddenByDefault: true),

                ColorColumn::make('text_color')
                    ->label(__('campaign_banner.table.text_color'))
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Get the relations defined for the resource.
     */
    public static function getRelations(): array
    {
        return [];
    }

    /**
     * Get the pages defined for the resource.
     */
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCampaignBanners::route('/'),
            'create' => Pages\CreateCampaignBanner::route('/create'),
            'edit' => Pages\EditCampaignBanner::route('/{record}/edit'),
        ];
    }
}
