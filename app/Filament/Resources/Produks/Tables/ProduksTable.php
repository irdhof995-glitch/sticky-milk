<?php

namespace App\Filament\Resources\Produks\Tables;

use App\Models\Produk;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProduksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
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
            ])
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