<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Kursu;
use App\Models\Materia;
use Filament\Forms\Form;
use App\Models\Kategoria;
use App\Models\TipuKursu;
use App\Models\FatinKursu;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\DatePicker;
use App\Filament\Resources\KursuResource\Pages;
use App\Filament\Resources\KursuResource\RelationManagers\PartisipantesRelationManager;
use Filament\Tables\Filters\SelectFilter;

class KursuResource extends Resource
{
    protected static ?string $model = Kursu::class;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $modelLabel    = 'Kursu';
    protected static ?string $pluralModelLabel = 'Kursus';
    protected static ?string $navigationGroup  = 'Master Data';
    

    /* -------- FORM -------- */
    public static function form(Form $form): Form
    {
        return $form->schema([
            /* 1️⃣  KATEGORI  */
            Select::make('kategoria_id')
                ->label('Kategoria')
                ->options(Kategoria::orderBy('naran')->pluck('naran','id'))
                ->reactive()
                ->afterStateUpdated(fn ($set) => $set('tipu_kursu_id', null))
                ->required(),

            /* 2️⃣  TIPU KURSUS (terfilter) */
            Select::make('tipu_kursu_id')
                ->label('Tipu Kursu')
                ->options(fn ($get) => TipuKursu::where('kategoria_id', $get('kategoria_id'))
                    ->orderBy('naran')
                    ->pluck('naran','id'))
                ->reactive()
                ->afterStateUpdated(fn ($set) => $set('materia_id', null))
                ->required(),
            /* 3️⃣  MATERIA (naran kursu) */

            Select::make('materia_id')
                ->label('Naran Kursu')
                ->options(fn ($get) => Materia::where('kategoria_id', $get('kategoria_id'))
                    ->orderBy('naran')
                    ->pluck('naran','id'))
                ->reactive()
                ->required(),

            /*  🌍  Fatin & Fundus  */
            Select::make('fatin_kursu_id')
                ->label('Fatin Kursu')
                ->options(function ($get) {
                    $kategoriaId = $get('kategoria_id');
                    if (!$kategoriaId) {
                        return []; // kosong saat kategori belum dipilih
                    }
                    return FatinKursu::where('kategoria_id', $kategoriaId)
                        ->orderBy('naran')
                        ->pluck('naran', 'id');
                })
                ->reactive()
                ->required()
                ->searchable(),
            
                Select::make('fundus_id')->label('Fundus')
                ->relationship('fundu','naran')->required(),

                  /* 🗓  TANGGAL */
            DatePicker::make('data_hahu')->label('Data Hahu')->required(),
            DatePicker::make('data_remata')->label('Data Remata')->required(),

            /* 👤  User pembuat  */
            Hidden::make('user_id')->default(fn () => Auth::id())->dehydrated(),
        ]);
    }

    /* -------- TABLE -------- */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('No.')->sortable(),
                TextColumn::make('materia.naran')->label('Naran Kursu')->searchable()->sortable(),
                TextColumn::make('kategoria.naran')->label('Kategoria')->sortable()->searchable(),
                TextColumn::make('tipu.naran')->label('Tipu Kursu')->sortable()->searchable(),
                TextColumn::make('fatin.naran')->label('Fatin Kursu')->sortable()->searchable(),
                TextColumn::make('fundu.naran')->label('Fundus')->sortable()->searchable(),
                TextColumn::make('data_hahu')->label('Data Hahu')->date('d-m-Y')->sortable(),
                TextColumn::make('data_remata')->label('Data Remata')->date('d-m-Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('kategoria_id')
                    ->relationship('kategoria', 'naran')->label('Kategoria'),

                SelectFilter::make('tipu_kursu_id')
                    ->relationship('tipu', 'naran')->label('Tipu Kursu')

            ])
            
            ->emptyStateHeading('Dadus Mamuk')
            ->actions([ 
                Tables\Actions\EditAction::make(), 
                Tables\Actions\DeleteAction::make() 
                ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([ Tables\Actions\DeleteBulkAction::make() ]),
            ]);
    }

    /* -------- RELATIONS -------- */
    public static function getRelations(): array
    {
        return [ PartisipantesRelationManager::class ];
    }

    /* -------- ROUTES / PAGES -------- */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListKursu::route('/'),
            'create' => Pages\CreateKursu::route('/create'),
            'edit'   => Pages\EditKursu::route('/{record}/edit'),
        ];
    }
}
