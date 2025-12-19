<?php

namespace App\Filament\Resources\ParamUserRols\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;

use App\Models\User;
use App\Models\ParamRol;
use Filament\Tables;

use Filament\Tables\Table;

class ParamUserRolsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_user')
                    ->label('Usuario')
                    ->formatStateUsing(fn($state) => User::find($state)?->name ?? '-')
                    ->searchable(),

                 Tables\Columns\TextColumn::make('id_rol')
                    ->label('Usuario')
                    ->formatStateUsing(fn($state) => ParamRol::find($state)?->name ?? '-')
                    ->searchable(),
                    
                TextColumn::make('estado')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
