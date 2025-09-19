<?php

namespace App\Filament\Resources\PacarResource\Pages;

use App\Filament\Resources\PacarResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPacars extends ListRecords
{
    protected static string $resource = PacarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
