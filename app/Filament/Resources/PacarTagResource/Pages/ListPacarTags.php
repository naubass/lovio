<?php

namespace App\Filament\Resources\PacarTagResource\Pages;

use App\Filament\Resources\PacarTagResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPacarTags extends ListRecords
{
    protected static string $resource = PacarTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
