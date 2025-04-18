<?php

namespace App\Filament\Resources\PlayerStatCorrectionResource\Pages;

use App\Filament\Resources\PlayerStatCorrectionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPlayerStatCorrection extends EditRecord
{
    protected static string $resource = PlayerStatCorrectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
