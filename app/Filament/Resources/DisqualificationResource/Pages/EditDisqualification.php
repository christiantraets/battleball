<?php

namespace App\Filament\Resources\DisqualificationResource\Pages;

use App\Filament\Resources\DisqualificationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDisqualification extends EditRecord
{
    protected static string $resource = DisqualificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
