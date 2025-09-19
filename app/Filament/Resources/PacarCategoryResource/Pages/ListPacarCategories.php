<?php

namespace App\Filament\Resources\PacarCategoryResource\Pages;

use App\Filament\Resources\PacarCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPacarCategories extends ListRecords
{
    protected static string $resource = PacarCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
