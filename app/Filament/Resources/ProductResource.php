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
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Section;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ProductResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ProductResource\RelationManagers;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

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
                Group::make()
                    ->schema([
                        Section::make('Product Information')
                            ->icon('heroicon-o-information-circle')
                            ->schema([

                                TextInput::make('name')
                                    ->label('Product Name')
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                                    ->lazy()
                                    ->required(),

                                TextInput::make('slug')
                                    ->prefix('URL')
                                    ->suffix('.html')
                                    ->required()
                                    ->readOnly(),

                                RichEditor::make('description')
                                    ->required()
                                    ->columnSpanFull(),
                            ])->columns(2),

                        Section::make('Inventory')
                            ->icon('heroicon-o-cube')
                            ->relationship('stock')
                            ->schema([
                                TextInput::make('sku')
                                    ->required(),
                                TextInput::make('barcode')
                                    ->required(),
                                TextInput::make('quantity')
                                    ->integer()
                                    ->required(),
                                TextInput::make('security_quantity')
                                    ->integer()
                                    ->required(),
                            ])->columns(2),

                        Section::make('Product Attributes')
                            ->relationship('attribute')
                            ->icon('heroicon-o-bookmark')
                            ->schema([
                                TextInput::make('weight')
                                    ->label('Weight (g)'),
                                TextInput::make('size')
                                    ->label('Size (cm)'),
                                TextInput::make('capacity')
                                    ->label('Capacity (ml)'),
                                TextInput::make('color')
                                    ->label('Color'),
                                TextInput::make('power')
                                    ->label('Power (W)'),
                                TextInput::make('voltage')
                                    ->label('Voltage (V)'),
                                TextInput::make('dimension')
                                    ->label('Dimension (cm)'),
                                TextInput::make('warranty')
                                    ->label('Warranty (month)'),
                            ])->columns(4),



                    ])->columnSpan(2),
                Group::make()
                    ->schema([

                        Section::make('Pricing')
                            ->icon('heroicon-o-currency-dollar')
                            ->schema([
                                TextInput::make('price')
                                    ->prefix('$')
                                    ->required(),
                            ])->columns(2),

                        Section::make('Product Image')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                FileUpload::make('image')
                                    ->image()
                                    ->directory('product')
                                    ->label('')
                                    ->required(),
                            ])->collapsed(),


                        Section::make('Product Visibility')
                            ->icon('heroicon-o-eye')
                            ->description('Control the visibility of this product.')
                            ->schema([

                                Toggle::make('is_active')
                                    ->label('Availability')
                                    ->inline(false)
                                    ->required(),

                                Toggle::make('featured')
                                    ->label('Featured')
                                    ->inline(false)
                                    ->required(),
                            ])->columns(2),

                        Section::make('Category & Brand')
                            ->icon('heroicon-o-tag')
                            ->schema([

                                Select::make('category_id')
                                    ->label('Category')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->searchDebounce(500)
                                    ->required(),

                                Select::make('brand_id')
                                    ->label('Brand')
                                    ->relationship('brand', 'name')
                                    ->searchable()
                                    ->searchDebounce(500),
                            ]),

                        Section::make('SEO')
                            ->icon('heroicon-o-key')
                            ->schema([
                                TextInput::make('meta_title')
                                    ->required(),
                                TextInput::make('meta_description')
                                    ->required(),
                            ]),
                    ])->columnSpan(1),
            ])->columns(3);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label(''),
                Tables\Columns\TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Availability')
                    ->alignCenter()
                    ->boolean(),
                Tables\Columns\TextColumn::make('brand.name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->alignCenter()
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->money()
                    ->alignCenter()
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock.sku')
                    ->alignCenter()
                    ->label('SKU')
                    ->searchable(),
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
                        true => 'Available',
                        false => 'Unavailable',
                    ]),
                SelectFilter::make('featured')
                    ->label('Featured')
                    ->options([
                        true => 'Featured',
                        false => 'Not Featured',
                    ]),
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
