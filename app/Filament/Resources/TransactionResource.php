<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Booking;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Transaction;
use Filament\Resources\Resource;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\RelationManagers;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'Transactions';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\Select::make('customer_id')
                ->label('Customer')
                ->options(User::role('customer')->pluck('name', 'id'))
                ->searchable()
                ->preload()
                ->required()
                ->live(), // wajib live agar dipakai oleh dependent select

                Forms\Components\Select::make('booking_id')
                ->label('Booking')
                ->preload()
                ->options(fn (callable $get) => 
                    Booking::with('pacar', 'pricing')
                        ->where('customer_id', $get('customer_id'))
                        ->get()
                        ->mapWithKeys(fn ($booking) => [
                            $booking->id => 'Booking #' . $booking->id . ' - ' . $booking->pacar->name
                        ])
                )
                ->required() 
                ->live()
                ->disabled(fn (callable $get) => $get('customer_id') === null)
                ->afterStateUpdated(function($state, callable $set) {
                    $booking = Booking::with(['pricing', 'pacar'])->find($state);
                    
                    if ($booking && $booking->pricing && $booking->pacar) {
                        $total = $booking->pricing->price + ($booking->pacar->harga_per_jam * $booking->duration_in_hours);
                        $set('total_amount', $total);
                    }
                })
                ->afterStateHydrated(function($state, callable $set) {
                    $booking = Booking::with(['pricing', 'pacar'])->find($state);
                    
                    if ($booking && $booking->pricing && $booking->pacar) {
                        $total = $booking->pricing->price + ($booking->pacar->harga_per_jam * $booking->duration_in_hours);
                        $set('total_amount', $total);
                    }
                }),

                Forms\Components\TextInput::make('total_amount')
                ->readOnly() // tidak boleh diinput manual, dihitung otomatis
                ->numeric()
                ->prefix('IDR')
                ->label('Total (otomatis)'),
                Forms\Components\Select::make('payment_type')
                ->options([
                    'manual' => 'Manual',
                    'midtrans' => 'Midtrans'
                ])
                ->required(),
                Forms\Components\ToggleButtons::make('is_paid')
                ->label('Apakah Sudah Membayar?')
                ->boolean()
                ->grouped()
                ->icons([
                    true => 'heroicon-o-check-circle',
                    false => 'heroicon-o-clock',
                ])
                ->required(),
                Forms\Components\DateTimePicker::make('paid_at')
                ->label('Waktu Pembayaran')
                ->minDate(now()->startOfDay())
                ->maxDate(now()->endOfDay())
                ->default(now())
                ->nullable(),
                Forms\Components\FileUpload::make('proof')
                ->label('Bukti Pembayaran')
                ->image()
                ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                Tables\Columns\ImageColumn::make('booking.user.profile_photo_path') // asumsi: kolom 'photo' pada users
                ->label('Photo')
                ->circular()
                ->height(50),
                Tables\Columns\TextColumn::make('booking.user.name')->label('Customer'),
                Tables\Columns\TextColumn::make('booking.pacar.name')->label('Pacar'),
                Tables\Columns\TextColumn::make('total_amount')->money('IDR'),
                Tables\Columns\TextColumn::make('payment_type'),
                Tables\Columns\IconColumn::make('is_paid')
                ->boolean()->trueColor('success')
                ->falseColor('danger')
                ->trueIcon('heroicon-o-check-circle')
                ->falseIcon('heroicon-o-x-circle')
                ->label('Terverifikasi'),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('approve')
                ->label('Approve')
                ->action(function (Transaction $record) {
                    $record->is_paid = true;
                    $record->save();

                    Notification::make()
                    ->title('Transaction Approve')
                    ->success()
                    ->body('Transaction has successfully Approved')
                    ->send();
                })
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (Transaction $record) => !$record->is_paid)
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
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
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
