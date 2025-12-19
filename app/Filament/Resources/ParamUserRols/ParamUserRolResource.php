<?php

namespace App\Filament\Resources\ParamUserRols;

use App\Filament\Resources\ParamUserRols\Pages\CreateParamUserRol;
use App\Filament\Resources\ParamUserRols\Pages\EditParamUserRol;
use App\Filament\Resources\ParamUserRols\Pages\ListParamUserRols;
use App\Filament\Resources\ParamUserRols\Pages\ViewParamUserRol;
use App\Filament\Resources\ParamUserRols\Schemas\ParamUserRolForm;
use App\Filament\Resources\ParamUserRols\Schemas\ParamUserRolInfolist;
use App\Filament\Resources\ParamUserRols\Tables\ParamUserRolsTable;
use App\Models\ParamUserRol;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ParamUserRolResource extends Resource
{
    protected static ?string $model = ParamUserRol::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'ParamUserRol';

    public static function form(Schema $schema): Schema
    {
        return ParamUserRolForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ParamUserRolInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ParamUserRolsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParamUserRols::route('/'),
            'create' => CreateParamUserRol::route('/create'),
            'view' => ViewParamUserRol::route('/{record}'),
            'edit' => EditParamUserRol::route('/{record}/edit'),
        ];
    }
}
