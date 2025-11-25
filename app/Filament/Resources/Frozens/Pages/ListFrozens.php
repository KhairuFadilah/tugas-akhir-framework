<?php

namespace App\Filament\Resources\Frozens\Pages;

use App\Filament\Resources\Frozens\FrozenResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFrozens extends ListRecords
{
    protected static string $resource = FrozenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
