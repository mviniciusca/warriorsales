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
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\DateTimePicker;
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
                Group::make()
                    ->schema([
                        Section::make('Product Information')
                            ->icon('heroicon-o-information-circle')
                            ->schema([

                                TextInput::make('name')
                                    ->label('Product Name')
                                    ->placeholder('---')
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                                    ->lazy()
                                    ->required(),

                                TextInput::make('slug')
                                    ->placeholder('generated automatically')
                                    ->prefix('URL')
                                    ->suffix('.html')
                                    ->required()
                                    ->readOnly(),

                                RichEditor::make('description')
                                    ->required()
                                    ->columnSpanFull(),
                            ])->columns(2),

                        Section::make('Image Slideshow')
                            ->description('Upload a product image. Up to 5 images can be uploaded.')
                            ->icon('heroicon-o-photo')
                            ->relationship('imageGallery')
                            ->schema([
                                Toggle::make('is_active')
                                    ->default(true)
                                    ->label('Active')
                                    ->inline(false)
                                    ->required()
                                    ->columnSpan(1),
                                FileUpload::make('images')
                                    ->image()
                                    ->imageEditor()
                                    ->imageEditorAspectRatios([
                                        '16:9',
                                        '4:3',
                                        '1:1',
                                    ])
                                    ->multiple()
                                    ->directory('product/image-gallery')
                                    ->reorderable()
                                    ->label('')
                                    ->columnSpan(5),
                            ])->collapsed()->columns(6),

                        Section::make('Inventory Information')
                            ->icon('heroicon-o-cube')
                            ->relationship('stock')
                            ->schema([
                                Group::make()
                                    ->relationship('stockSetting')
                                    ->schema([

                                        Select::make('stock_status')
                                            ->label('Stock Status')
                                            ->helperText('The stock status of this product.')
                                            ->default('in-stock')
                                            ->options([
                                                'in-stock' => 'In Stock',
                                                'out-of-stock' => 'Out of Stock',
                                                'pre-order' => 'Pre Order',
                                                'low-stock' => 'Low Stock',
                                                'discontinued' => 'Discontinued',
                                            ])
                                            ->required(),

                                        DatePicker::make('stock_availability_date')
                                            ->label('Selling Date')
                                            ->timezone('America/Sao_Paulo')
                                            ->native(false)
                                            ->displayFormat('d/m/Y')
                                            ->seconds(false)
                                            ->default(now())
                                            ->helperText('The date when this product will be available for selling.')
                                            ->required(),

                                        DatePicker::make('stock_eda')
                                            ->label('Stock Estimated Date of Arrival')
                                            ->timezone('America/Sao_Paulo')
                                            ->native(false)
                                            ->displayFormat('d/m/Y')
                                            ->seconds(false)
                                            ->default(now())
                                            ->helperText('The date when this product will be available in stock. This information is not visible to the customer.')
                                            ->required(),
                                    ]),

                                Group::make()
                                    ->schema([
                                        TextInput::make('sku')
                                            ->placeholder('---')
                                            ->label('SKU')
                                            ->helperText('Stock Keeping Unit')
                                            ->required(),
                                        TextInput::make('barcode')
                                            ->placeholder('---')
                                            ->helperText('Leave blank if you don\'t have a barcode.'),
                                        TextInput::make('quantity')
                                            ->placeholder('---')
                                            ->helperText('The current quantity of this product in stock.')
                                            ->integer()
                                            ->required(),
                                        TextInput::make('security_quantity')
                                            ->placeholder('---')
                                            ->helperText('The minimum quantity of this product that should be in stock.')
                                            ->integer()
                                            ->required(),
                                    ])
                            ])->columns(2)->collapsible(),

                        Section::make('Product Attributes')
                            ->description('All attributes are optional.')
                            ->relationship('attribute')
                            ->icon('heroicon-o-bookmark')
                            ->schema([
                                TextInput::make('weight')
                                    ->placeholder('---')
                                    ->label('Weight (g)'),
                                TextInput::make('size')
                                    ->placeholder('---')
                                    ->label('Size'),
                                TextInput::make('capacity')
                                    ->placeholder('---')
                                    ->label('Capacity (ml)'),
                                TextInput::make('color')
                                    ->placeholder('---')
                                    ->label('Color'),
                                TextInput::make('power')
                                    ->placeholder('---')
                                    ->label('Power (W)'),
                                TextInput::make('voltage')
                                    ->placeholder('---')
                                    ->label('Voltage (V)'),
                                TextInput::make('dimension')
                                    ->placeholder('---')
                                    ->label('Dimension (cm)'),
                                TextInput::make('warranty')
                                    ->placeholder('---')
                                    ->label('Warranty (month)'),
                            ])->columns(4),

                    ])->columnSpan(2),
                Group::make()
                    ->schema([

                        Section::make('Pricing')
                            ->icon('heroicon-o-currency-dollar')
                            ->schema([
                                TextInput::make('price')
                                    ->placeholder('---')
                                    ->label('Price')
                                    ->prefix('$')
                                    ->required(),
                            ])->columns(2),

                        Section::make('Product Image')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                FileUpload::make('image')
                                    ->image()
                                    ->imageEditor()
                                    ->reorderable()
                                    ->imageEditorAspectRatios([
                                        '16:9',
                                        '4:3',
                                        '1:1',
                                    ])
                                    ->directory('product')
                                    ->maxFiles(5)
                                    ->label('')
                                    ->required(),
                            ])->collapsible(),


                        Section::make('Product Visibility')
                            ->icon('heroicon-o-eye')
                            ->schema([

                                Toggle::make('is_active')
                                    ->label('Availability')
                                    ->inline(false)
                                    ->required(),

                                Toggle::make('is_featured')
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

                    ])->columnSpan(1),
            ])->columns(3);
    }
    public static function table(Table $table): Table
    {
        return $table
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
                SelectFilter::make('is_featured')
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
