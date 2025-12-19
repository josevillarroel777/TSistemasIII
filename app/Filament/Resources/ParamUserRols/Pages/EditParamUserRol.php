<?php

namespace App\Filament\Resources\ParamUserRols\Pages;

use App\Filament\Resources\ParamUserRols\ParamUserRolResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditParamUserRol extends EditRecord
{
    protected static string $resource = ParamUserRolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
