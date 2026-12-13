<?php

namespace App\Filament\Resources\Produks\Tables;

use App\Models\Produk;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProduksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->disk(config('filesystems.default'))
                    ->visibility('public')
                    ->imageSize(64)
                    ->square()
                    ->alt(fn (Produk $record): string => 'Gambar '.$record->nama_lengkap),
                TextColumn::make('varian_rasa')
                    ->label('Varian rasa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ukuran_cup')
                    ->label('Ukuran')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'Small' => 'gray',
                        'Medium' => 'info',
                        'Jumbo' => 'primary',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('harga')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                Split::make([
                    Stack::make([
                        TextColumn::make('varian_rasa')
                            ->label('Varian rasa')
                            ->weight(FontWeight::Bold)
                            ->searchable()
                            ->sortable(),
                        TextColumn::make('ukuran_cup')
                            ->label('Ukuran')
                            ->badge()
                            ->color(fn (string $state) => match ($state) {
                                'Small' => 'gray',
                                'Medium' => 'info',
                                'Jumbo' => 'primary',
                                default => 'gray',
                            })
                            ->sortable(),
                    ]),
                    TextColumn::make('harga')
                        ->money('IDR', locale: 'id')
                        ->weight(FontWeight::Bold)
                        ->sortable()
                        ->grow(false),
                ]),
            ])
            ->contentGrid([
                'default' => 1,
                'md' => 2,
                'xl' => 3,
            ])
            ->stackedOnMobile()
            ->filters([
                SelectFilter::make('ukuran_cup')
                    ->label('Ukuran')
                    ->options([
                        'Small' => 'Small',
                        'Medium' => 'Medium',
                        'Jumbo' => 'Jumbo',
                    ]),
            ])
            ->defaultSort('varian_rasa')
            ->recordUrl(null)
            ->recordAction('view')
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->modalHeading('Detail produk')
                    ->schema([
                        FileUpload::make('gambar')
                            ->label('Gambar produk')
                            ->image()
                            ->disk(config('filesystems.default'))
                            ->visibility('public'),
                        TextInput::make('varian_rasa')
                            ->label('Varian rasa'),
                        Select::make('ukuran_cup')
                            ->label('Ukuran cup')
                            ->options([
                                'Small' => 'Small',
                                'Medium' => 'Medium',
                                'Jumbo' => 'Jumbo',
                            ]),
                        TextInput::make('harga')
                            ->label('Harga')
                            ->prefix('Rp')
                            ->formatStateUsing(fn (int|float|string $state): string => number_format((float) $state, 0, ',', '.')),
                    ]),
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (Produk $record) => $record->penjualan()->exists()),
            ]);
    }
}
