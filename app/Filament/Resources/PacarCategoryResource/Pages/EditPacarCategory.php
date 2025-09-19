<?php

namespace App\Filament\Resources\PacarCategoryResource\Pages;

use App\Filament\Resources\PacarCategoryResource;
use App\Models\PacarCategory;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditPacarCategory extends EditRecord
{
    protected static string $resource = PacarCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }

    // Ambil data kategori dari pacar_id yang sama, dan masukkan ke repeater
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $categories = PacarCategory::where('pacar_id', $this->record->pacar_id)
        ->get('category_id')
        ->map(fn ($item) => ['category_id' => $item->category_id])
        ->toArray();

        return [
            'pacar_id' => $this->record->pacar_id,
            'categories' => $categories,
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        // Hapus data kategori lama
        PacarCategory::where('pacar_id', $data['pacar_id'])->delete();

        // Simpan Kategori Baru
        foreach ($data['categories'] as $category) {
            PacarCategory::create([
                'pacar_id' => $data['pacar_id'],
                'category_id' =>$category['category_id'],
            ]);
        }

        return $record;
    }
}
