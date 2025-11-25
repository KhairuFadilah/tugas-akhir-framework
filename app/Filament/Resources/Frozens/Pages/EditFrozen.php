<?php

namespace App\Filament\Resources\Frozens\Pages;

use App\Filament\Resources\Frozens\FrozenResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFrozen extends EditRecord
{
    protected static string $resource = FrozenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
