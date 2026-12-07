<?php

namespace App\Filament\Resources\Pengeluarans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PengeluaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    Stack::make([
                        TextColumn::make('nama_biaya')
                            ->label('Nama biaya')
                            ->weight(FontWeight::Bold)
                            ->searchable(),
                        TextColumn::make('tanggal')
                            ->label('Tanggal')
                            ->date('d M Y')
                            ->sortable()
                            ->color('gray'),
                    ]),
                    TextColumn::make('nominal')
                        ->money('IDR', locale: 'id')
                        ->weight(FontWeight::Bold)
                        ->sortable()
                        ->grow(false)
                        ->summarize(Sum::make()->label('Total')->money('IDR', locale: 'id')),
                ]),
            ])
            ->contentGrid([
                'default' => 1,
                'md' => 2,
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
            ])
            ->defaultSort('tanggal', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
