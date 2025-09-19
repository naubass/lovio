<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use Filament\Actions;
use App\Models\Category;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\CategoryResource;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;

    protected function handleRecordCreation(array $data): Category
    {
        $categories = $data['multiple_categories'] ?? [];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
            ]);
        }

        Notification::make()
            ->title('Category berhasil ditambahkan.')
            ->success()
            ->send();

        return new Category();
    }

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}
