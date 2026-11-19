<?php

namespace App\Filament\Resources\Pengeluarans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PengeluaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('tanggal')
                    ->required()
                    ->default(now())
                    ->maxDate(now()),

                TextInput::make('nama_biaya')
                    ->label('Nama biaya')
                    ->required()
                    ->maxLength(100)
                    ->datalist([
                        'Sewa lahan CFD',
                        'Kebersihan',
                        'Parkir',
                        'Es batu',
                        'Cup dan sedotan',
                    ]),

                TextInput::make('nominal')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('Rp'),
            ]);
    }
}