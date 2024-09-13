<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DisqualificationResource\Pages;
use App\Filament\Resources\DisqualificationResource\RelationManagers;
use App\Models\Disqualification;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DisqualificationResource extends Resource
{
    protected static ?string $model = Disqualification::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Tournaments';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\BelongsToSelect::make('tournament_id')
                    ->relationship('tournament', 'name')
                    ->required(),
                Forms\Components\BelongsToSelect::make('player_id')
                    ->relationship('player', 'name')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tournament.name')
                    ->label('Tournament'),
                Tables\Columns\TextColumn::make('player.name')
                    ->label('Player'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListDisqualifications::route('/'),
            'create' => Pages\CreateDisqualification::route('/create'),
            'edit' => Pages\EditDisqualification::route('/{record}/edit'),
        ];
    }
}
