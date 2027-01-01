<?php

namespace App\Filament\Resources\ExpertValues\Pages;

use App\Filament\Resources\ExpertValues\ExpertValueResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageExpertValues extends ManageRecords
{
    protected static string $resource = ExpertValueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
