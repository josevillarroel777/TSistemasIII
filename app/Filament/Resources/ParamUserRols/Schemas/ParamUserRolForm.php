<?php

namespace App\Filament\Resources\ParamUserRols\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

use App\Models\User;
use App\Models\ParamRol;
use Filament\Forms\Components\Select;

class ParamUserRolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_user')
                    ->label('Usuario')
                    ->options(User::pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Select::make('id_rol')
                    ->label('Rol')
                    ->options(ParamRol::where('estado', 1)
                        ->pluck('rol', 'id'))
                    ->searchable()
                    ->required(),
                TextInput::make('estado')
                    ->numeric()
                    ->default(1),
            ]);
    }
}
