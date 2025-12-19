<?php

namespace App\Filament\Resources\ParamUserRols\Pages;

use App\Filament\Resources\ParamUserRols\ParamUserRolResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListParamUserRols extends ListRecords
{
    protected static string $resource = ParamUserRolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
