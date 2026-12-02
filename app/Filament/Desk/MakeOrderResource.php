<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MakeOrderResource\Pages;
use App\Models\MakeOrder;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MakeOrderResource extends Resource
{
    protected static ?string $model = MakeOrder::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationLabel = 'Make orders';

    protected static ?string $modelLabel = 'Manufacturing Orders';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('item')->label('Item')->required()->maxLength(180),
                Forms\Components\TextInput::make('qty')->label('Quantity')->numeric(),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\Toggle::make('released')->label('Released'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item')->label('Item')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('qty')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\IconColumn::make('released')->label('Released')->boolean(),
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
