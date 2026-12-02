<?php

namespace App\Filament\Desk;

use App\Filament\Desk\EnvelopeCatResource\Pages;
use App\Models\EnvelopeCat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EnvelopeCatResource extends Resource
{
    protected static ?string $model = EnvelopeCat::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Envelopes';

    protected static ?string $modelLabel = 'Budget Categories';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('category')->label('Category')->required()->maxLength(180),
                Forms\Components\TextInput::make('cap')->label('Monthly cap')->numeric(),
                Forms\Components\Toggle::make('rolls')->label('Rolls forward'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('category')->label('Category')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cap')->label('Monthly cap')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('rolls')->label('Rolls forward')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
