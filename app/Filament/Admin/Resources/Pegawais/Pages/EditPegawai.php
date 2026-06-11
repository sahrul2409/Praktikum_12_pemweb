<?php

namespace App\Filament\Admin\Resources\Pegawais\Pages;

use App\Filament\Admin\Resources\Pegawais\PegawaiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPegawai extends EditRecord
{
    protected static string $resource = PegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
