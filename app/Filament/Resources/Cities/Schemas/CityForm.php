<?php

namespace App\Filament\Resources\Cities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kota')
                    ->description('Lengkapi detail informasi kota di sini.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kota')
                            ->required()
                            ->maxLength(255),

                        FileUpload::make('photo')
                            ->label('Foto Kota')
                            ->image()
                            ->directory('cities')
                            ->required(),
                    ]),
            ]);
    }
}
