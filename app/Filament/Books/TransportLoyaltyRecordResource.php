<?php

namespace App\Filament\Books;

use App\Filament\Books\TransportLoyaltyRecordResource\Pages;
use App\Models\TransportLoyaltyRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TransportLoyaltyRecordResource extends Resource
{
    protected static ?string $model = TransportLoyaltyRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Transport Loyalty';

    protected static ?string $modelLabel = 'Transport Loyalty';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('member_code')->label('Member code')->required()->maxLength(180),
                Forms\Components\TextInput::make('points_balance')->label('Points')->numeric(),
                Forms\Components\DatePicker::make('joined_on')->label('Joined'),
                Forms\Components\TextInput::make('trip_cost')->label('Trip cost')->numeric(),
                Forms\Components\Toggle::make('delivered')->label('Delivered'),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('member_code')->label('Member code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('points_balance')->label('Points')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('joined_on')->label('Joined')->date()->sortable(),
                Tables\Columns\TextColumn::make('trip_cost')->label('Trip cost')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('delivered')->label('Delivered')->boolean(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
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
