<?php

namespace App\Filament\Resources\CourceResource\Pages;

use App\Filament\Resources\CourceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCource extends EditRecord
{
    protected static string $resource = CourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
