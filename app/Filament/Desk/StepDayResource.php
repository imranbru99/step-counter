<?php

namespace App\Filament\Desk;

use App\Filament\Desk\StepDayResource\Pages;
use App\Models\StepDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StepDayResource extends Resource
{
    protected static ?string $model = StepDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $navigationLabel = 'Steps';

    protected static ?string $modelLabel = 'Step Counter';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\TextInput::make('steps')->label('Steps')->numeric(),
                Forms\Components\Select::make('source')->label('Source')->options(['phone' => 'Phone', 'watch' => 'Watch', 'manual' => 'Manual'])->required(),
                Forms\Components\TextInput::make('goal')->label('Goal')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('steps')->label('Steps')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source')->label('Source')->badge()->searchable(),
                Tables\Columns\TextColumn::make('goal')->label('Goal')->searchable()->sortable(),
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
