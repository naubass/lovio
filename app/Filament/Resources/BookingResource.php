<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Pacar;
use App\Models\Booking;
use App\Models\Pricing;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Wizard;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\BookingResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\BookingResource\RelationManagers;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationGroup = 'Transactions';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Wizard::make([
                    Forms\Components\Wizard\Step::make('Pilih Paket')
                        ->schema([
                            Grid::make(2)->schema([
                                Forms\Components\Select::make('pricing_id')
                                    ->label('Paket Service')
                                    ->relationship('pricing', 'name')
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn($state, Callable $set) => $set('price', Pricing::find($state)?->price))
                                    ->afterStateHydrated(fn(Callable $set, Callable $get) => $set('price', Pricing::find($get('pricing_id'))?->price)),
                                Forms\Components\TextInput::make('price')
                                    ->label('Harga Paket')
                                    ->prefix('IDR')
                                    ->readOnly()
                                    ->numeric()
                                    ->required(),
                            ]),
                        ]),

                    Forms\Components\Wizard\Step::make('Data Customer')
                        ->schema([
                            Grid::make(2)->schema([
                                Forms\Components\Select::make('customer_id')
                                    ->label('Your Email')
                                    ->options(fn () => User::role('customer')->pluck('email', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        $user = User::find($state);
                                        if ($user) {
                                            $set('name', $user->name);
                                        }
                                    })
                                    ->afterStateHydrated(function (callable $set, $state) {
                                        $user = User::find($state);
                                        if ($user) {
                                            $set('name', $user->name);
                                        }
                                    }),
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->readOnly()
                                    ->maxLength(255),
                            ]),
                        ]),

                    Forms\Components\Wizard\Step::make('Detail Booking')
                        ->schema([
                            Grid::make(2)->schema([
                                Forms\Components\Select::make('pacar_id')
                                    ->label('Pilih Pacar')
                                    ->relationship('pacar', 'name')
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn($state, Callable $set) => $set('harga_per_jam', Pacar::find($state)?->harga_per_jam))
                                    ->afterStateHydrated(fn(Callable $set, Callable $get) => $set('harga_per_jam', Pacar::find($get('pacar_id'))?->harga_per_jam)),
                                Forms\Components\TextInput::make('harga_per_jam')
                                    ->label('Harga Pacar')
                                    ->readOnly()
                                    ->numeric()
                                    ->required()
                                    ->prefix('IDR'),
                            ]),
                            Grid::make(2)->schema([
                                Forms\Components\TextInput::make('duration_in_hours')
                                    ->label('Durasi (jam)')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Jam')
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $startedAt = $get('started_at');
                                        if ($startedAt && $state) {
                                            $endedAt = Carbon::parse($startedAt)->addHours((int) $state);
                                            $set('ended_at', $endedAt->format('Y-m-d H:i:s'));
                                        }
                                    }),
                                Forms\Components\DateTimePicker::make('started_at')
                                    ->label('Mulai Booking')
                                    ->required()
                                    ->timezone('Asia/Jakarta')
                                    ->minDate(now())
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $duration = $get('duration_in_hours');
                                        if ($state && $duration) {
                                            $endedAt = Carbon::parse($state)->addHours((int)$duration);
                                            $set('ended_at', $endedAt->format('Y-m-d H:i:s'));
                                        }
                                    }),
                            ]),
                            Forms\Components\DateTimePicker::make('ended_at')
                                ->label('Selesai Booking')
                                ->timezone('Asia/Jakarta')
                                ->readOnly(),

                            Forms\Components\Select::make('status')
                                ->label('Status (Default: Pending)')
                                ->options(Booking::STATUS)
                                ->preload()
                                ->required(), 
                        ]),

                    Forms\Components\Wizard\Step::make('Lokasi (Offline)')
                        ->schema([
                            Grid::make(2)->schema([
                                Forms\Components\TextInput::make('location_address')->label('Alamat')->nullable(),
                                Forms\Components\TextInput::make('location_lat')->label('Latitude')->numeric()->nullable(),
                                Forms\Components\TextInput::make('location_lng')->label('Longitude')->numeric()->nullable(),
                            ])
                        ]),
                ])
                ->columnSpan('full')
                ->columns(1)
                ->skippable()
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
                Tables\Columns\TextColumn::make('user.name')->label('Customer'),
                Tables\Columns\TextColumn::make('pricing.name')->label('Paket'),
                Tables\Columns\TextColumn::make('pacar.name')->label('Pacar'),
                Tables\Columns\TextColumn::make('started_at')->dateTime()->timezone('Asia/Jakarta'),
                Tables\Columns\TextColumn::make('ended_at')->dateTime(),
                Tables\Columns\TextColumn::make('duration_in_hours')->label('Duration'),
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
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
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
