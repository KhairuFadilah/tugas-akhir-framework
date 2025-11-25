<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer_name')->required(),
                TextInput::make('email')->email(),
                TextInput::make('phone'),
                Textarea::make('address'),
                TextInput::make('product')->required(),
                TextInput::make('quantity')->numeric()->required(),
                TextInput::make('total_price')->numeric()->required()->label('Total Harga'),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'processing' => 'Processing',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending'),
                Textarea::make('notes'),
            ]);
    }
}
