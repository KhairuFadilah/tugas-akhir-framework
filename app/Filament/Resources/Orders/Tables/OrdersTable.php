<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('customer_name')->searchable()->limit(30),
                TextColumn::make('product')->searchable()->limit(30),
                TextColumn::make('quantity')->sortable(),
                TextColumn::make('total_price')->money('IDR')->sortable(),
                TextColumn::make('status')->sortable(),
                TextColumn::make('created_at')->dateTime()->label('Dibuat'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                Action::make('mark_processing')
                    ->label('Set Dalam Proses')
                    ->action(function (Order $record) {
                        $record->update(['status' => 'processing']);
                    })
                    ->requiresConfirmation(),
                Action::make('mark_completed')
                    ->label('Set Selesai')
                    ->action(function (Order $record) {
                        $record->update(['status' => 'completed']);
                    })
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
    //public static function getPages(): array
    //{
    //    return [
    //        'index' => Pages\ListOrders::route('/'),
    //        'create' => Pages\CreateOrder::route('/create'),
    //        'edit' => Pages\EditOrder::route('/{record}/edit'),
    //    ];
    //}
}
