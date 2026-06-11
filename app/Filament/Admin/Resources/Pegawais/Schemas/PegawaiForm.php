<?php

namespace App\Filament\Admin\Resources\Pegawais\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PegawaiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->label('User')
                    ->numeric()
                    ->required(),

                TextInput::make('nim')
                    ->label('NIM')
                    ->required()
                    ->maxLength(20),

                TextInput::make('nama')
                    ->label('Nama Pegawai')
                    ->required()
                    ->maxLength(100),

                Select::make('gender')
                    ->label('Jenis Kelamin')
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ])
                    ->required(),

                Select::make('divisi_id')
                    ->label('Divisi')
                    ->relationship('divisi', 'nama_divisi')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('jabatan_id')
                    ->label('Jabatan')
                    ->relationship('jabatan', 'nama_jabatan')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('tmp_lahir')
                    ->label('Tempat Lahir')
                    ->required()
                    ->maxLength(100),

                DatePicker::make('tgl_lahir')
                    ->label('Tanggal Lahir')
                    ->required(),

                TextInput::make('hp')
                    ->label('No HP')
                    ->tel()
                    ->required()
                    ->maxLength(20),

                Textarea::make('alamat')
                    ->label('Alamat')
                    ->required()
                    ->columnSpanFull(),

                FileUpload::make('foto')
                    ->label('Foto Pegawai')
                    ->image()
                    ->directory('pegawai')
                    ->imageEditor()
                    ->maxSize(2048)
                    ->nullable(),
            ]);
    }
}