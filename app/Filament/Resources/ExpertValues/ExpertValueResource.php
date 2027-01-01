<?php

namespace App\Filament\Resources\ExpertValues;

use App\Filament\Resources\ExpertValues\Pages\ManageExpertValues;
use App\Models\ExpertValue;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExpertValueResource extends Resource
{
    protected static ?string $model = ExpertValue::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('framework_id')
                    ->label('Framework')
                    ->relationship('framework', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                Select::make('criterion_id')
                    ->label('Kriteria')
                    ->relationship('criterion', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                TextInput::make('score')
                    ->label('Skor')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->maxValue(10)
                    ->step(0.1),
                TextInput::make('mb')
                    ->label('MB')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->maxValue(1)
                    ->step(0.01),
                TextInput::make('md')
                    ->label('MD')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->maxValue(1)
                    ->step(0.01),
                TextInput::make('cf_pakar')
                    ->label('CF Pakar')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->maxValue(1)
                    ->step(0.01),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('framework.name')
                    ->label('Framework')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('criterion.code')
                    ->label('Kode')
                    ->sortable(),
                TextColumn::make('criterion.name')
                    ->label('Kriteria')
                    ->searchable(),
                TextColumn::make('score')
                    ->label('Skor')
                    ->sortable(),
                TextColumn::make('mb')
                    ->label('MB'),
                TextColumn::make('md')
                    ->label('MD'),
                TextColumn::make('cf_pakar')
                    ->label('CF Pakar')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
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

    public static function getPages(): array
    {
        return [
            'index' => ManageExpertValues::route('/'),
        ];
    }
}
