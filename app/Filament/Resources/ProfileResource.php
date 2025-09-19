<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Profile;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ProfileResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ProfileResource\RelationManagers;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationGroup = 'Info Profiles';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\Select::make('user_id')
                ->label('User')
                ->options(User::role(['customer', 'pacar'])->pluck('name', 'id'))
                ->preload()
                ->searchable()
                ->required(),
                Forms\Components\DatePicker::make('birth_date')
                ->label('Birth Date')
                ->required()
                ->maxDate(now()->subYears(18)) // maksimal tanggal lahir adalah 18 tahun yang lalu (umur minimal 18)
                ->minDate(now()->subYears(35)) // minimal tanggal lahir adalah 35 tahun yang lalu (umur maksimal 35)
                ->native(false),
                Forms\Components\TextInput::make('phone')
                ->tel()
                ->maxLength(20)
                ->required(),
                Forms\Components\Textarea::make('bio')
                ->maxLength(500)
                ->columnSpanFull(),
                Forms\Components\Select::make('gender_id')
                ->label('Gender')
                ->relationship('gender', 'name')
                ->required(),
                Forms\Components\Select::make('location_id')
                ->label('Location')
                ->relationship(
                    name: 'location', 
                    titleAttribute: 'full_location',
                    modifyQueryUsing: fn ($query) => $query->orderby('city')
                )
                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->city}, {$record->province}")
                ->preload()
                ->searchable()
                ->required(),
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

                Tables\Columns\TextColumn::make('user.name')->label('User')->searchable()->sortable(),

                Tables\Columns\TextColumn::make('birth_date')->date(),

                Tables\Columns\TextColumn::make('gender.name')->label('Gender'),

                Tables\Columns\TextColumn::make('location.city')->label('City')->sortable(),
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
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProfiles::route('/'),
            'create' => Pages\CreateProfile::route('/create'),
            'edit' => Pages\EditProfile::route('/{record}/edit'),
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
