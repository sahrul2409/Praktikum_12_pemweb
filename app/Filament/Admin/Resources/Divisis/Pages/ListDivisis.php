<?php

namespace App\Filament\Admin\Resources\Divisis\Pages;

use App\Filament\Admin\Resources\Divisis\DivisiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDivisis extends ListRecords
{
    protected static string $resource = DivisiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
