<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EbookResource\Pages;
use App\Models\Ebook;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class EbookResource extends Resource
{
    protected static ?string $model = Ebook::class;
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Books';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (string $state, callable $set) =>
                    $set('slug', Str::slug($state))),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            Forms\Components\TextInput::make('author_name')
                ->required()
                ->maxLength(255)
                ->default('Study Book Zone'),

            Forms\Components\Textarea::make('short_description')
                ->required()
                ->rows(2)
                ->columnSpanFull(),

            Forms\Components\RichEditor::make('description')
                ->required()
                ->columnSpanFull(),

            Forms\Components\TextInput::make('price')
                ->numeric()
                ->prefix('৳')
                ->required(),

            Forms\Components\TextInput::make('discount_price')
                ->numeric()
                ->prefix('৳')
                ->nullable(),

            Forms\Components\FileUpload::make('cover_image')
                ->image()
                ->disk('public')
                ->directory('covers')
                ->imageEditor(),

            Forms\Components\TagsInput::make('features')
                ->placeholder('Add a feature and press Enter')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->disk('public')
                    ->label('Cover'),
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('price')->money('BDT'),
                Tables\Columns\TextColumn::make('discount_price')->money('BDT'),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEbooks::route('/'),
            'create' => Pages\CreateEbook::route('/create'),
            'edit' => Pages\EditEbook::route('/{record}/edit'),
        ];
    }
}