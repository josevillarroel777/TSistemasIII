<?php

namespace App\Filament\Resources\ParamUserRols\Pages;

use App\Filament\Resources\ParamUserRols\ParamUserRolResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewParamUserRol extends ViewRecord
{
    protected static string $resource = ParamUserRolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
