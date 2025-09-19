<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PacarCategoryResource\Pages;
use App\Filament\Resources\PacarCategoryResource\RelationManagers;
use App\Models\PacarCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PacarCategoryResource extends Resource
{
    protected static ?string $model = PacarCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark-square';

    protected static ?string $navigationGroup = 'Pacars';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\Select::make('pacar_id') 
                ->label('Nama Pacar')
                ->relationship('pacar', 'name')
                ->searchable()
                ->preload()
                ->required(),
                Forms\Components\Repeater::make('categories')
                ->schema([
                    Forms\Components\Select::make('category_id')
                    ->label('Choose Category')
                    ->relationship('category', 'name')
                    ->preload()
                    ->searchable()
                    ->required(),
                ])
                ->minItems(1)
                ->columns(1),   
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                Tables\Columns\ImageColumn::make('pacar.user.profile_photo_path') // asumsi: kolom 'photo' pada users
                ->label('Photo')
                ->circular()
                ->height(50),
                Tables\Columns\TextColumn::make('pacar.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category.name')->searchable()->sortable(),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPacarCategories::route('/'),
            'create' => Pages\CreatePacarCategory::route('/create'),
            'edit' => Pages\EditPacarCategory::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
