<?php

namespace App\Filament\Resources\PacarResource\Pages;

use App\Filament\Resources\PacarResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPacar extends EditRecord
{
    protected static string $resource = PacarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
