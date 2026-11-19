<?php

namespace App\Filament\Resources\Penjualans\Tables;

use App\Models\Produk;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PenjualansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Jam')
                    ->time('H:i')
                    ->sortable(),
                TextColumn::make('no_nota')
                    ->label('Nota')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('produk.varian_rasa')
                    ->label('Rasa')
                    ->searchable(),
                TextColumn::make('produk.ukuran_cup')
                    ->label('Ukuran')
                    ->badge()
                    ->color(fn (?string $state) => match ($state) {
                        'Medium' => 'info',
                        'Jumbo' => 'primary',
                        default => 'gray',
                    }),
                TextColumn::make('jumlah_cup')
                    ->label('Cup')
                    ->numeric()
                    ->summarize(Sum::make()->label('Total cup')),
                TextColumn::make('total_harga')
                    ->label('Total')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->summarize(Sum::make()->label('Omzet')->money('IDR', locale: 'id')),
            ])
            ->filters([
                Filter::make('tanggal')
                    ->schema([
                        DatePicker::make('dari')->label('Dari tanggal'),
                        DatePicker::make('sampai')->label('Sampai tanggal'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['dari'] ?? null, fn (Builder $q, $tanggal) => $q->whereDate('tanggal', '>=', $tanggal))
                        ->when($data['sampai'] ?? null, fn (Builder $q, $tanggal) => $q->whereDate('tanggal', '<=', $tanggal))),

                SelectFilter::make('rasa')
                    ->label('Rasa')
                    ->options(fn () => Produk::query()
                        ->orderBy('varian_rasa')
                        ->distinct()
                        ->pluck('varian_rasa', 'varian_rasa')
                        ->all())
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['value'] ?? null, fn (Builder $q, $rasa) => $q->whereHas('produk', fn (Builder $p) => $p->where('varian_rasa', $rasa)))),

                SelectFilter::make('ukuran')
                    ->label('Ukuran')
                    ->options([
                        'Small' => 'Small',
                        'Medium' => 'Medium',
                        'Jumbo' => 'Jumbo',
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['value'] ?? null, fn (Builder $q, $ukuran) => $q->whereHas('produk', fn (Builder $p) => $p->where('ukuran_cup', $ukuran)))),
            ])
            ->groups([
                Group::make('no_nota')->label('Per nota')->collapsible(),
                Group::make('tanggal')->label('Per tanggal')->date()->collapsible(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                DeleteAction::make()
                    ->modalHeading('Hapus baris penjualan ini?')
                    ->modalDescription('Baris ini juga hilang dari rekap pendapatan.'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}