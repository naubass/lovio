<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use App\Models\Schedule;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Transaction;
use Filament\Resources\Resource;

use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Wizard\Step;
use Filament\Forms\Components\DateTimePicker;
use App\Filament\Resources\ScheduleResource\Pages;

class ScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;

    protected static ?string $navigationGroup = 'Transactions';
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Jadwal Kencan';
    protected static ?string $pluralModelLabel = 'Jadwal';
    protected static ?string $modelLabel = 'Jadwal';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Wizard::make([
                Step::make('Pilih Transaksi')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('transaction_id')
                                ->label('Pilih Transaksi')
                                ->relationship('transaction', 'id')
                                ->preload()
                                ->required()
                                ->live()
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $transaction = Transaction::with('booking')->find($state);
                                    if ($transaction && $transaction->booking) {
                                        $set('started_at', Carbon::parse($transaction->booking->started_at)->format('Y-m-d H:i:s'));
                                        $set('ended_at', Carbon::parse($transaction->booking->ended_at)->format('Y-m-d H:i:s'));
                                    } else {
                                        $set('started_at', null);
                                        $set('ended_at', null);
                                    }
                                })
                        ]),
                    ]),

                Step::make('Detail Jadwal')
                    ->schema([
                        Grid::make(2)->schema([
                            DateTimePicker::make('started_at')
                                ->label('Mulai Kencan')
                                ->timezone('Asia/Jakarta')
                                ->required()
                                ->readOnly(),

                            DateTimePicker::make('ended_at')
                                ->label('Akhir Kencan')
                                ->timezone('Asia/Jakarta')
                                ->required()
                                ->readOnly()
                        ]),
                    ]),
                Step::make('Catatan & Status')
                    ->schema([
                        Grid::make(1)->schema([
                            TextArea::make('notes')
                                ->label('Catatan Tambahan')
                                ->placeholder('Contoh: Lokasi bertemu, hal penting, dll.')
                                ->maxLength(500)
                                ->required(),

                            Select::make('status')
                                ->label('Status Jadwal')
                                ->options(Schedule::STATUS)
                                ->default('upcoming')
                                ->required(),
                        ]),
                    ])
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
                Tables\Columns\ImageColumn::make('transaction.booking.user.profile_photo_url')
                    ->label('Photo')
                    ->circular()
                    ->sortable(),

                Tables\Columns\TextColumn::make('transaction.booking.user.name')
                    ->label('Customer')
                    ->sortable(),

                Tables\Columns\TextColumn::make('transaction.booking.pacar.name')
                    ->label('Pacar')
                    ->sortable(),

                Tables\Columns\TextColumn::make('started_at')
                    ->label('Mulai')
                    ->timezone('Asia/Jakarta')
                    ->dateTime('d M Y H:i'),

                Tables\Columns\TextColumn::make('ended_at')
                    ->label('Selesai')
                    ->timezone('Asia/Jakarta')
                    ->dateTime('d M Y H:i'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'upcoming' => 'gray',
                        'in_progress' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                    }),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSchedules::route('/'),
            'create' => Pages\CreateSchedule::route('/create'),
            'edit' => Pages\EditSchedule::route('/{record}/edit'),
        ];
    }
}
