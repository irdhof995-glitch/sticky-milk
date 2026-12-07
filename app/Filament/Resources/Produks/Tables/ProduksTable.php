<?php

namespace App\Filament\Resources\Produks\Tables;

use App\Models\Produk;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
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
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (Produk $record) => $record->penjualan()->exists()),
            ]);
    }
}
