<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PolisiaReportResource\Pages\ListPolisiaReports;
use App\Models\Polisia;
use App\Models\Divisaun;
use App\Models\Unidade;
use App\Models\Departamentu;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;

class PolisiaReportResource extends Resource
{
    protected static ?string $model = Polisia::class;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    protected static ?string $navigationIcon  = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Relatoriu';

    public static function getPages(): array
    {
        return [
            'index' => ListPolisiaReports::route('/'),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('No.')->sortable(),
                TextColumn::make('kodigu')->label('Kódigu')->sortable()->searchable(),
                TextColumn::make('naran')->label('Naran')->sortable()->searchable(),
                TextColumn::make('sexu')->label('Sexu')->sortable(),
                TextColumn::make('unidade.naran')->label('Unidade')->sortable()->searchable(),
                TextColumn::make('departamentu.naran')->label('Departamentu')->sortable()->searchable(),
                TextColumn::make('diviza.naran')->label('Divizaun')->sortable()->searchable(),
            ])
            ->emptyStateHeading('Dadus Mamuk')
            ->headerActions([
                Tables\Actions\Action::make('export')
                    ->label('Export / Print')
                    ->icon('heroicon-o-printer')
                    ->form([
                        Select::make('diviza_id')  // Pastikan ini 'diviza_id' bukan 'divizaun_id'
                            ->label('Divizaun')
                            ->options(fn () => Divisaun::orderBy('naran')->pluck('naran', 'id'))
                            ->searchable()
                            ->placeholder('Hotu-Hotu'),

                        Select::make('unidade_id')
                            ->label('Unidade')
                            ->options(fn () => Unidade::orderBy('naran')->pluck('naran', 'id'))
                            ->searchable()
                            ->placeholder('Hotu-Hotu'),

                        Select::make('departamentu_id')
                            ->label('Departamentu')
                            ->options(fn () => Departamentu::orderBy('naran')->pluck('naran', 'id'))
                            ->searchable()
                            ->placeholder('Hotu-Hotu'),
                    ])
                    ->action(function (array $data, HasTable $livewire) {
                        $params = array_filter([
                            'diviza_id'       => $data['diviza_id'] ?? null,
                            'unidade_id'      => $data['unidade_id'] ?? null,
                            'departamentu_id' => $data['departamentu_id'] ?? null,
                        ]);

                        $query = http_build_query($params);
                        $url = route('polisia_report.export_pdf') . ($query ? "?{$query}" : '');

                        // Gunakan dispatchBrowserEvent dari $livewire
                        return redirect()->away($url);
                    })
                    ->openUrlInNewTab(),
            ])
            ->actions([])
            ->bulkActions([]);
    }
}
