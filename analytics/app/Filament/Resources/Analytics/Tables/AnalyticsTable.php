<?php

namespace App\Filament\Resources\Analytics\Tables;

use App\Models\Analytic;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AnalyticsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('key')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->placeholder('Invitado')
                    ->searchable(),
                TextColumn::make('product.name')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('order.order_number')
                    ->label('Pedido')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('key')
                    ->options([
                        Analytic::KEY_CATALOG_SEARCH => Analytic::KEY_CATALOG_SEARCH,
                        Analytic::KEY_PRODUCT_VIEWED => Analytic::KEY_PRODUCT_VIEWED,
                        Analytic::KEY_PRODUCT_ADDED_TO_CART => Analytic::KEY_PRODUCT_ADDED_TO_CART,
                        Analytic::KEY_CART_QUANTITY_UPDATED => Analytic::KEY_CART_QUANTITY_UPDATED,
                        Analytic::KEY_PRODUCT_REMOVED_FROM_CART => Analytic::KEY_PRODUCT_REMOVED_FROM_CART,
                        Analytic::KEY_CHECKOUT_STARTED => Analytic::KEY_CHECKOUT_STARTED,
                        Analytic::KEY_ORDER_COMPLETED => Analytic::KEY_ORDER_COMPLETED,
                        Analytic::KEY_PRODUCT_PURCHASED => Analytic::KEY_PRODUCT_PURCHASED,
                        Analytic::KEY_USER_REGISTERED => Analytic::KEY_USER_REGISTERED,
                        Analytic::KEY_USER_LOGGED_IN => Analytic::KEY_USER_LOGGED_IN,
                        Analytic::KEY_USER_UPDATED => Analytic::KEY_USER_UPDATED,
                        Analytic::KEY_USER_DELETED => Analytic::KEY_USER_DELETED,
                        Analytic::KEY_ERROR_OCCURRED => Analytic::KEY_ERROR_OCCURRED,
                    ]),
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
