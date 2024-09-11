<?php

namespace App\Filament\Resources\DisqualificationResource\Pages;

use App\Filament\Resources\DisqualificationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDisqualifications extends ListRecords
{
    protected static string $resource = DisqualificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
