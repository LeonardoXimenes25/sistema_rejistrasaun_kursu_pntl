<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KursuReportResource\Pages\ListKursuReports;
use App\Models\Kategoria;
use App\Models\Kursu;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KursuReportResource extends Resource
{
    protected static ?string $model = Kursu::class;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    protected static ?string $navigationIcon  = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Relatoriu';

    public static function getPages(): array
    {
        return [
            'index' => ListKursuReports::route('/'),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('No.')->sortable(),
                TextColumn::make('materia.naran')->label('Naran Kursu')->searchable()->sortable(),
                TextColumn::make('kategoria.naran')->label('Kategoria')->searchable()->sortable(),
                TextColumn::make('tipu.naran')->label('Tipu Kursu')->searchable()->sortable(),
                TextColumn::make('fatin.naran')->label('Fatin Kursu')->searchable()->sortable(),
                TextColumn::make('fundu.naran')->label('Fundus')->searchable()->sortable(),
                TextColumn::make('data_hahu')->label('Data Hahu')->date('d-m-Y')->sortable(),
                TextColumn::make('data_remata')->label('Data Remata')->date('d-m-Y')->sortable(),
            ])
            ->emptyStateHeading('Dadus Mamuk')
            ->headerActions([
                Tables\Actions\Action::make('export')
                    ->label('Export / Print')
                    ->icon('heroicon-o-printer')
                    ->form([
                        Select::make('kategoria_id')
                            ->label('Kategoria')
                            ->options(fn () => Kategoria::orderBy('naran')->pluck('naran', 'id'))
                            ->searchable()
                            ->placeholder('Hotu-Hotu'),

                        Select::make('year')
                            ->label('Tinan')
                            ->options(fn () =>
                                Kursu::selectRaw('YEAR(data_hahu) as y')
                                    ->distinct()
                                    ->orderBy('y', 'desc')
                                    ->pluck('y', 'y')
                            )
                            ->placeholder('Hotu-Hotu'),
                    ])
                    ->action(function (array $data) {
                        $params = array_filter([
                            'kategoria_id' => $data['kategoria_id'] ?? null,
                            'year'         => $data['year'] ?? null,
                        ]);

                        return redirect()->route('kursu_report.export_pdf', $params);
                    })
                    ->openUrlInNewTab(),
            ])
            ->actions([])
            ->bulkActions([]);
    }
}
