<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Booking;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\ChatSession;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ChatSessionResource\Pages;
use App\Filament\Resources\ChatSessionResource\RelationManagers;
use App\Filament\Resources\ChatSessionResource\RelationManagers\MessagesRelationManager;

class ChatSessionResource extends Resource
{
    protected static ?string $model = ChatSession::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-oval-left-ellipsis';

    protected static ?string $navigationGroup = 'Chatting';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\Select::make('booking_id')
                ->relationship('booking', 'id')
                ->preload()
                ->required()
                ->live()
                ->afterStateUpdated(function($state, callable $set){
                    $booking = Booking::with(['user', 'pacar'])->find($state);
                    
                    if ($booking && $booking->user->id && $booking->pacar->id) {
                        $set('customer_id', $booking->user->id);
                        $set('pacar_id', $booking->pacar->id);
                    }
                }),
                Forms\Components\TextInput::make('customer_id')
                ->label('Nama Customer')
                ->readOnly()
                ->required(),
                Forms\Components\TextInput::make('pacar_id')
                ->label('Nama Pacar')
                ->readOnly()
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                Tables\Columns\TextColumn::make('booking.id'),
                Tables\Columns\ImageColumn::make('booking.user.profile_photo_path')->circular()->height(50)->label('Photo'),
                Tables\Columns\TextColumn::make('booking.user.name')->label('Customer'),
                Tables\Columns\ImageColumn::make('booking.pacar.user.profile_photo_path')->circular()->height(50)->label('Photo'),
                Tables\Columns\TextColumn::make('pacar.name')->label('Pacar'),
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
            MessagesRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChatSessions::route('/'),
            'create' => Pages\CreateChatSession::route('/create'),
            'edit' => Pages\EditChatSession::route('/{record}/edit'),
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
