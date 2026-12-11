<?php

namespace App\Filament\Resources\Exceptions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ExceptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('exception_class')
                    ->badge()
                    ->color('danger')
                    ->searchable(),
                TextColumn::make('message')
                    ->limit(60)
                    ->searchable(),
                TextColumn::make('user.name')
                    ->placeholder('Invitado')
                    ->searchable(),
                TextColumn::make('method')
                    ->badge()
                    ->searchable(),
                TextColumn::make('url')
                    ->limit(35)
                    ->searchable(),
                TextColumn::make('resolved_at')
                    ->label('Resuelto')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Pendiente')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('resolved_at')
                    ->label('Estado')
                    ->nullable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
