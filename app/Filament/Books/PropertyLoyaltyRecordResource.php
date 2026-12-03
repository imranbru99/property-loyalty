<?php

namespace App\Filament\Books;

use App\Filament\Books\PropertyLoyaltyRecordResource\Pages;
use App\Models\PropertyLoyaltyRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PropertyLoyaltyRecordResource extends Resource
{
    protected static ?string $model = PropertyLoyaltyRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Property Loyalty';

    protected static ?string $modelLabel = 'Property Loyalty';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('member_code')->label('Member code')->required()->maxLength(180),
                Forms\Components\TextInput::make('points_balance')->label('Points')->numeric(),
                Forms\Components\Select::make('tier_name')->label('Tier')->options(['guest' => 'Guest', 'silver' => 'Silver', 'gold' => 'Gold', 'house' => 'House'])->required(),
                Forms\Components\TextInput::make('money_amount')->label('Amount')->numeric(),
                Forms\Components\TextInput::make('tax_amount')->label('Tax')->numeric(),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('member_code')->label('Member code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('points_balance')->label('Points')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tier_name')->label('Tier')->badge()->searchable(),
                Tables\Columns\TextColumn::make('money_amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tax_amount')->label('Tax')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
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
