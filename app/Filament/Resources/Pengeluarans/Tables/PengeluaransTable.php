<?php

namespace App\Filament\Resources\Pengeluarans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
<<<<<<< HEAD
use Filament\Forms\Components\TextInput;
=======
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
>>>>>>> origin/main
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
            ->recordUrl(null)
            ->recordAction('view')
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->modalHeading('Detail pengeluaran')
                    ->schema([
                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->displayFormat('d M Y'),
                        TextInput::make('nama_biaya')
                            ->label('Nama biaya'),
                        TextInput::make('nominal')
                            ->label('Nominal')
                            ->prefix('Rp')
                            ->formatStateUsing(fn (int|float|string $state): string => number_format((float) $state, 0, ',', '.')),
                    ]),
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
