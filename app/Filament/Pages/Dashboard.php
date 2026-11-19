<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static ?string $navigationLabel = 'Rekap';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-chart-bar';

    public function getTitle(): string | Htmlable
    {
        return 'Rekap Pendapatan';
    }

    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()
                ->description('Kosongkan tanggal untuk melihat 7 hari terakhir.')
                ->schema([
                    DatePicker::make('dari')
                        ->label('Dari tanggal')
                        ->maxDate(now())
                        ->live(),
                    DatePicker::make('sampai')
                        ->label('Sampai tanggal')
                        ->maxDate(now())
                        ->live(),
                ])
                ->columns(2),
        ]);
    }
}