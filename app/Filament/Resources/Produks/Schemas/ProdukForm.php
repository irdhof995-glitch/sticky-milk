<?php

namespace App\Filament\Resources\Produks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class ProdukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('varian_rasa')
                    ->label('Varian rasa')
                    ->required()
                    ->maxLength(50),

                Select::make('ukuran_cup')
                    ->label('Ukuran cup')
                    ->options([
                        'Small' => 'Small',
                        'Medium' => 'Medium',
                        'Jumbo' => 'Jumbo',
                    ])
                    ->required()
                    ->unique(
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, callable $get) => $rule->where('varian_rasa', $get('varian_rasa')),
                    )
                    ->validationMessages([
                        'unique' => 'Varian ini sudah punya ukuran yang sama.',
                    ]),

                TextInput::make('harga')
                    ->label('Harga')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('Rp'),

                FileUpload::make('gambar')
                    ->label('Gambar produk')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->disk(config('filesystems.default'))
                    ->directory('produk')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->preventFilePathTampering(),
            ]);
    }
}
