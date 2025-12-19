<?php

namespace App\Filament\Resources\ParamRols\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ParamRolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('rol')
                    ->required(),
                Toggle::make('estado'),
            ]);
    }
}
