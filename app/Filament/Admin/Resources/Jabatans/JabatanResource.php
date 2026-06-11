<?php

namespace App\Filament\Admin\Resources\Jabatans;

use App\Filament\Admin\Resources\Jabatans\Pages\CreateJabatan;
use App\Filament\Admin\Resources\Jabatans\Pages\EditJabatan;
use App\Filament\Admin\Resources\Jabatans\Pages\ListJabatans;
use App\Filament\Admin\Resources\Jabatans\Schemas\JabatanForm;
use App\Filament\Admin\Resources\Jabatans\Tables\JabatansTable;
use App\Models\Jabatan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JabatanResource extends Resource
{
    protected static ?string $model = Jabatan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_jabatan';

    public static function form(Schema $schema): Schema
    {
        return JabatanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JabatansTable::configure($table);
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
            'index' => ListJabatans::route('/'),
            'create' => CreateJabatan::route('/create'),
            'edit' => EditJabatan::route('/{record}/edit'),
        ];
    }
}
