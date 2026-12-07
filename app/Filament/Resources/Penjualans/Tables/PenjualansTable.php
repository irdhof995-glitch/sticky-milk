<?php

namespace App\Filament\Resources\Penjualans\Tables;

use App\Models\Produk;
use Carbon\Carbon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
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
                Split::make([
                    Stack::make([
                        TextColumn::make('produk.varian_rasa')
                            ->label('Rasa')
                            ->weight(FontWeight::Bold)
                            ->searchable(),
                        TextColumn::make('produk.ukuran_cup')
                            ->label('Ukuran')
                            ->badge()
                            ->color(fn (?string $state) => match ($state) {
                                'Medium' => 'info',
                                'Jumbo' => 'primary',
                                default => 'gray',
                            })
                            ->description(fn ($record): string => implode(' · ', array_filter([
                                $record->jumlah_cup . ' cup',
                                Carbon::parse($record->tanggal)->translatedFormat('d M Y'),
                                Carbon::parse($record->created_at)->format('H:i'),
                                $record->no_nota,
                            ]))),
                    ]),
                    TextColumn::make('total_harga')
                        ->label('Total')
                        ->money('IDR', locale: 'id')
                        ->weight(FontWeight::Bold)
                        ->grow(false)
                        ->summarize(Sum::make()->label('Omzet')->money('IDR', locale: 'id')),
                ]),
            ])
            ->contentGrid([
                'default' => 1,
                'md' => 2,
                'xl' => 3,
            ])
            ->stackedOnMobile()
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
