<?php

namespace App\Filament\Resources\ChatSessionResource\RelationManagers;

use App\Models\ChatSession;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MessagesRelationManager extends RelationManager
{
    protected static string $relationship = 'messages';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('chat_session_id')
                ->relationship('chatSession', 'id')
                ->preload()
                ->live()
                ->required()
                ->afterStateUpdated(function($state, callable $set) {
                    $chatSession = ChatSession::with(['customer', 'pacar'])->find($state);

                    if ($chatSession && $chatSession->customer->id && $chatSession->pacar->id) {
                        $set('sender_id', $chatSession->customer->id);
                        $set('receiver_id', $chatSession->pacar->id);
                    }
                }),
                Forms\Components\TextInput::make('sender_id')
                    ->label('Pengirim')
                    ->readOnly()
                    ->required(),
                Forms\Components\TextInput::make('receiver_id')
                    ->label('Penerima')
                    ->readOnly()
                    ->required(),
                Forms\Components\Textarea::make('message')
                    ->required(),
                Forms\Components\Toggle::make('is_read')
                    ->label('Sudah dibaca?'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('message')
            ->columns([
                Tables\Columns\ImageColumn::make('sender.profile_photo_path')->circular()->height(50)->label('photo'),
                Tables\Columns\TextColumn::make('sender.name')->label('Pengirim'),
                Tables\Columns\TextColumn::make('message')->limit(50),
                Tables\Columns\ImageColumn::make('chatSession.pacar.user.profile_photo_path')->circular()->height(50)->label('photo'),
                Tables\Columns\TextColumn::make('receiver.name')->label('Penerima'),
                Tables\Columns\IconColumn::make('is_read')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->since(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
