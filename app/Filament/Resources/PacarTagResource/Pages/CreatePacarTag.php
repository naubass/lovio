<?php

namespace App\Filament\Resources\PacarTagResource\Pages;

use App\Filament\Resources\PacarTagResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\PacarTag;

class CreatePacarTag extends CreateRecord
{
    protected static string $resource = PacarTagResource::class;

    // Override method ini agar tidak insert data kosong otomatis
    protected function handleRecordCreation(array $data): PacarTag
    {
        $pacarId = $data['pacar_id'];
        $tags = $data['tags'];

        // Insert banyak record sesuai tags
        foreach ($tags as $tag) {
            PacarTag::create([
                'pacar_id' => $pacarId,
                'tag_id' => $tag['tag_id'],
            ]);
        }

        // Return dummy record supaya tidak error
        // Karena sebenarnya kita sudah insert manual
        return new PacarTag();
    }

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}

