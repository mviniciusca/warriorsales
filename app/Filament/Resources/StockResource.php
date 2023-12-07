<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Stock;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Section;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\StockResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\StockResource\RelationManagers;

class StockResource extends Resource
{
    protected static ?string $model = Stock::class;

    protected static ?string $navigationGroup = 'Store';

    protected static ?string $navigationParentItem = 'Products';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Stock';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Product Overview')
                    ->relationship('product')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->disabled()
                            ->label('Product Name'),
                        Forms\Components\Toggle::make('is_active')
                            ->inline(false)
                            ->onColor('success')
                            ->offColor('danger')
                            ->label('Product Availability'),
                    ])
                    ->columns(2),
                Section::make('Stock Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('quantity')
                            ->label('Quantity')
                            ->required(),
                        Forms\Components\TextInput::make('security_quantity')
                            ->label('Security Quantity')
                            ->required(),
                        Forms\Components\TextInput::make('sku')
                            ->label('SKU')
                            ->required(),
                        Forms\Components\TextInput::make('barcode')
                            ->label('Barcode')
                            ->required(),
                    ]),
                Section::make('Stock Control')
                    ->relationship('stockSetting')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('stock_status')
                            ->options([
                                'in-stock' => 'In Stock',
                                'out-of-stock' => 'Out of Stock',
                                'pre-order' => 'Pre-Order',
                                'low-stock' => 'Low Stock',
                                'discontinued' => 'Discontinued',
                            ])
                            ->label('Stock Status')
                            ->required(),
                        Forms\Components\DateTimePicker::make('stock_eda')
                            ->label('Stock EDA'),
                        Forms\Components\DateTimePicker::make('stock_availability_date')
                            ->label('Sell Estimated Date'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('product.image')
                    ->label(''),
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Product Name')
                    ->sortable(),
                Tables\Columns\IconColumn::make('product.is_active')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-x-mark')
                    ->label('Availability')
                    ->alignCenter()
                    ->sortable(),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Quantity')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('security_quantity')
                    ->label('Security Quantity')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),
                Tables\Columns\TextColumn::make('barcode')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    //Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageStocks::route('/'),
        ];
    }
}
