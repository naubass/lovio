<?php

namespace App\Filament\Resources\TagResource\Pages;

use App\Models\Tag;
use Filament\Notifications\Notification;
use App\Filament\Resources\TagResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTag extends CreateRecord
{
    protected static string $resource = TagResource::class;
    
    // Override handleRecordCreation untuk insert manual.
    protected function handleRecordCreation(array $data): Tag
    {
        $tags = $data['multiple_tags'] ?? [];

        foreach ($tags as $tag) {
            Tag::create([
                'name' => $tag['name'],
            ]);
        }

        Notification::make()
            ->title('Tags berhasil ditambahkan.')
            ->success()
            ->send();

        // Return dummy object agar Filament tidak error
        return new Tag();
    }

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}

