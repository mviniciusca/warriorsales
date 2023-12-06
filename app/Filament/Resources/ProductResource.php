<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Product;
use Filament\Forms\Set;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Section;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ProductResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ProductResource\RelationManagers;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Store';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Product Information')
                    ->icon('heroicon-o-information-circle')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Product Name')
                            ->columnSpanFull()
                            ->live()
                            ->lazy()
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                            ->required(),
                        Forms\Components\Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->optionsLimit(5)
                            ->searchable()
                            ->searchDebounce(500)
                            ->required(),
                        Forms\Components\Select::make('brand_id')
                            ->label('Brand')
                            ->relationship('brand', 'name')
                            ->optionsLimit(5)
                            ->searchable()
                            ->searchDebounce(500)
                            ->required(),
                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->disabled()
                            ->dehydrated()
                            ->required(),
                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\RichEditor::make('description')
                            ->label('Product Description')
                            ->columnSpanFull()
                            ->required(),
                    ]),
                Section::make('Product Image')
                    ->description('The image will be used in the product details page.')
                    ->icon('heroicon-o-photo')
                    ->collapsible()
                    ->collapsed()
                    ->columns(1)
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->image()
                            ->required(),
                    ]),
                Section::make('Inventory Information')
                    ->description('The stock will be used in the product details page.')
                    ->icon('heroicon-o-cube')
                    ->relationship('stock')
                    ->columns(4)
                    ->schema([
                        Forms\Components\Select::make('stock.status')
                            ->label('Stock Status')
                            ->options([
                                'in stock'     => 'In Stock',
                                'out of stock' => 'Out of Stock',
                                'low stock'    => 'Low Stock',
                                'pre-order'    => 'Pre-Order',
                                'back-order'   => 'Back-Order',
                                'discontinued' => 'Discontinued',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('sku')
                            ->label('SKU')
                            ->required(),
                        Forms\Components\TextInput::make('barcode')
                            ->label('Barcode')
                            ->required(),
                        Forms\Components\TextInput::make('quantity')
                            ->label('Stock Quantity')
                            ->placeholder('The quantity in stock')
                            ->required()
                            ->numeric(),
                        Forms\Components\TextInput::make('security_quantity')
                            ->label('Stock Security Quantity')
                            ->required()
                            ->placeholder('The minimum quantity to be in stock')
                            ->numeric(),
                    ]),
                Section::make('Product Visibility')
                    ->icon('heroicon-o-eye')
                    ->columns(2)
                    ->description('Control the visibility of this product.')
                    ->schema([
                        Forms\Components\Toggle::make('featured')
                            ->label('Featured'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active'),
                    ]),
                Section::make('Product Attributes')
                    ->description('All attributes are optional.')
                    ->columns(4)
                    ->icon('heroicon-o-tag')
                    ->relationship('attribute')
                    ->schema([
                        Forms\Components\TextInput::make('size')
                            ->label('Size (cm)'),
                        Forms\Components\TextInput::make('color')
                            ->label('Color'),
                        Forms\Components\TextInput::make('weight')
                            ->label('Weight (g)'),
                        Forms\Components\TextInput::make('capacity')
                            ->label('Capacity (ml)'),
                        Forms\Components\TextInput::make('dimension')
                            ->label('Dimensions (cm)'),
                        Forms\Components\TextInput::make('power')
                            ->label('Power (W)'),
                        Forms\Components\TextInput::make('voltage')
                            ->label('Voltage (V)'),
                        Forms\Components\TextInput::make('warranty')
                            ->label('Warranty (mouths)'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->size(80),
                Tables\Columns\TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('brand.name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock.sku')
                    ->label('SKU')
                    ->searchable(),
                Tables\Columns\ToggleColumn::make('featured')
                    ->label('Featured'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Availability')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('is_active')
                    ->label('Product Status')
                    ->options([
                        true  => 'Available',
                        false => 'Unavailable',
                    ]),
                SelectFilter::make('featured')
                    ->label('Featured')
                    ->options([
                        true  => 'Featured',
                        false => 'Not Featured',
                    ]),
            ])
            ->actions([
                //Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit'   => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
