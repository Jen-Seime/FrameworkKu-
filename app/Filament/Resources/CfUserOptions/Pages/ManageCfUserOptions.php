<?php

namespace App\Filament\Resources\CfUserOptions\Pages;

use App\Filament\Resources\CfUserOptions\CfUserOptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCfUserOptions extends ManageRecords
{
    protected static string $resource = CfUserOptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
