<?php

namespace App\Livewire\Profile;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\View\View;
use Livewire\Component;
use Lunar\Facades\CartSession;
use Lunar\Models\Order;
use Lunar\Models\OrderLine;

/**
 * Livewire component for displaying items of a specific order using a Filament table.
 */
class OrderLines extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    /**
     * The Lunar Order instance.
     */
    public Order $order;

    /**
     * Define the Filament table configuration.
     *
     * @param  Table  $table  The Filament table builder.
     */
    public function table(Table $table): Table
    {
        return $table
            ->query(
                OrderLine::where('order_id', $this->order->id)
            )
            ->columns([
                TextColumn::make('description')
                    ->label(__('profile.orders.items.description'))
                    ->description(fn (OrderLine $record) => $record->identifier)
                    ->wrap(),

                TextColumn::make('quantity')
                    ->label(__('profile.orders.items.quantity'))
                    ->alignCenter(),

                TextColumn::make('unit_price')
                    ->label(__('profile.orders.items.unit_price'))
                    ->formatStateUsing(fn ($state) => $state?->formatted())
                    ->alignRight(),

                TextColumn::make('total')
                    ->label(__('profile.orders.items.total'))
                    ->formatStateUsing(fn ($state) => $state?->formatted())
                    ->weight('bold')
                    ->alignRight(),
            ])
            ->headerActions([
                Action::make('reorder')
                    ->label(__('profile.orders.reorder'))
                    ->icon('heroicon-o-shopping-cart')
                    ->color('success')
                    ->action(fn () => $this->reorderItems()),

                Action::make('download_invoice')
                    ->label(__('profile.orders.download_invoice'))
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('primary')
                    ->url(fn () => route('profile.orders.invoice', $this->order))
                    ->openUrlInNewTab(),
            ])
            ->paginated(false);
    }

    /**
     * Iterates through the order lines and adds available purchasable items
     * with sufficient stock back into the current Lunar cart session.
     * Dispatches an event to update cart UI and sends a notification.
     */
    public function reorderItems(): void
    {
        $addedCount = 0;

        foreach ($this->order->lines as $line) {
            if ($line->purchasable && $line->purchasable->stock >= $line->quantity) {
                CartSession::manager()->add(
                    $line->purchasable,
                    $line->quantity,
                    (array) ($line->meta ?? [])
                );
                $addedCount++;
            }
        }

        if ($addedCount > 0) {
            $this->dispatch('add-to-cart');

            Notification::make()
                ->title(__('profile.orders.reorder_success'))
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title(__('profile.orders.reorder_failed'))
                ->warning()
                ->send();
        }
    }

    /**
     * Render the component view.
     */
    public function render(): View
    {
        return view('livewire.profile.order-lines');
    }
}
