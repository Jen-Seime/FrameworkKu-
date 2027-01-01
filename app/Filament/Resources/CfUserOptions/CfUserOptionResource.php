<?php

namespace App\Filament\Resources\CfUserOptions;

use App\Filament\Resources\CfUserOptions\Pages\ManageCfUserOptions;
use App\Models\CfUserOption;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CfUserOptionResource extends Resource
{
    protected static ?string $model = CfUserOption::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->label('Pilihan Jawaban')
                    ->required()
                    ->maxLength(255),
                TextInput::make('value')
                    ->label('Nilai CF User')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->maxValue(1)
                    ->step(0.1),
                TextInput::make('sort_order')
                    ->label('Urutan Tampil')
                    ->numeric()
                    ->required()
                    ->minValue(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                TextColumn::make('label')
                    ->label('Pilihan Jawaban')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('value')
                    ->label('Nilai CF User')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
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
            'index' => ManageCfUserOptions::route('/'),
        ];
    }
}
