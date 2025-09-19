<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Pacar;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\PacarResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PacarResource\RelationManagers;
use App\Filament\Resources\PacarResource\RelationManagers\CommentsRelationManager;
use App\Filament\Resources\PacarResource\RelationManagers\TestimonialsRelationManager;

class PacarResource extends Resource
{
    protected static ?string $model = Pacar::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationGroup = 'Pacars';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\Select::make('user_id')
                ->label('Pacar')
                ->options(function () {
                    return User::role('pacar')->pluck('name', 'id');
                })
                ->preload()
                ->required(),
                Forms\Components\TextInput::make('name')
                ->required(),
                Forms\Components\TextInput::make('harga_per_jam')
                ->numeric()
                ->prefix('IDR')
                ->required(),
                Forms\Components\Select::make('status')
                ->options(Pacar::STATUS)
                ->preload()
                ->required(),
                Forms\Components\TextInput::make('rating')
                ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                Tables\Columns\ImageColumn::make('user.profile_photo_path') // asumsi: kolom 'photo' pada users
                ->label('Photo')
                ->circular()
                ->height(50),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('harga_per_jam')->money('IDR'),
                Tables\Columns\TextColumn::make('status'),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make()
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
            TestimonialsRelationManager::class,
            CommentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPacars::route('/'),
            'create' => Pages\CreatePacar::route('/create'),
            'edit' => Pages\EditPacar::route('/{record}/edit'),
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
