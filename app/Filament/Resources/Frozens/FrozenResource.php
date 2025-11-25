<?php

namespace App\Filament\Resources\Frozens;

use App\Filament\Resources\Frozens\Pages\CreateFrozen;
use App\Filament\Resources\Frozens\Pages\EditFrozen;
use App\Filament\Resources\Frozens\Pages\ListFrozens;
use App\Filament\Resources\Frozens\Schemas\FrozenForm;
use App\Filament\Resources\Frozens\Tables\FrozensTable;
use App\Models\Frozen;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FrozenResource extends Resource
{
    protected static ?string $model = Frozen::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Produk';

    protected static ?string $navigationLabel = 'Frozen Food';

    public static function form(Schema $schema): Schema
    {
        return FrozenForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FrozensTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFrozens::route('/'),
            'create' => CreateFrozen::route('/create'),
            'edit' => EditFrozen::route('/{record}/edit'),
        ];
    }
}
