<?php

namespace App\Filament\Resources\PacarCategoryResource\Pages;

use App\Filament\Resources\PacarCategoryResource;
use App\Models\PacarCategory;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePacarCategory extends CreateRecord
{
    protected static string $resource = PacarCategoryResource::class;

    protected function handleRecordCreation(array $data): PacarCategory
    {
        $pacarId = $data['pacar_id'];
        $categories = $data['categories'];

        foreach ($categories as $category) {
            PacarCategory::create([
                'pacar_id' => $pacarId, 
                'category_id' => $category['category_id'],
            ]);
        }

        return new PacarCategory();
    }

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}
