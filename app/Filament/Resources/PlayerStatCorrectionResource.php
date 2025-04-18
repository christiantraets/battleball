<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlayerStatCorrectionResource\Pages;
use App\Filament\Resources\PlayerStatCorrectionResource\RelationManagers;
use App\Models\PlayerStatCorrection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PlayerStatCorrectionResource extends Resource
{
    protected static ?string $model = PlayerStatCorrection::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('player_id')
                    ->relationship('player', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('tournament_id')
                    ->relationship('tournament', 'name')
                    ->required(),

                Forms\Components\Select::make('type')
                    ->options([
                        'elo' => 'ELO',
                        'gamescore' => 'Gamescore',
                        'tileslocked' => 'Tiles Locked',
                        'wins' => 'Wins',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('value')
                    ->numeric()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('player.name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('tournament.name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('type')->badge(),
                Tables\Columns\TextColumn::make('value')->sortable(),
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
            'index' => Pages\ListPlayerStatCorrections::route('/'),
            'create' => Pages\CreatePlayerStatCorrection::route('/create'),
            'edit' => Pages\EditPlayerStatCorrection::route('/{record}/edit'),
        ];
    }
}
