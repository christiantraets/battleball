<?php

namespace App\Filament\Resources\PlayerStatCorrectionResource\Pages;

use App\Filament\Resources\PlayerStatCorrectionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPlayerStatCorrections extends ListRecords
{
    protected static string $resource = PlayerStatCorrectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
