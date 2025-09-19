<?php

namespace App\Filament\Resources\PacarTagResource\Pages;

use App\Filament\Resources\PacarTagResource;
use App\Models\PacarTag;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditPacarTag extends EditRecord
{
    protected static string $resource = PacarTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $tags = PacarTag::where('pacar_id', $this->record->pacar_id)
        ->get('tag_id')
        ->map(fn ($item) => ['tag_id' => $item->tag_id])
        ->toArray();

        return [
            'pacar_id' => $this->record->pacar_id,
            'tags' => $tags,
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        // Hapus data tag lama
        PacarTag::where('pacar_id', $data['pacar_id'])->delete();

        // Simpan data tag baru
        foreach ($data['tags'] as $tag) {
            PacarTag::create([
                'pacar_id' => $data['pacar_id'],
                'tag_id' => $tag['tag_id']
            ]);
        }

        return $record;
    }
}
