<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WeekCardResource\Pages;
use App\Models\WeekCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WeekCardResource extends Resource
{
    protected static ?string $model = WeekCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-view-columns';

    protected static ?string $navigationLabel = 'Board';

    protected static ?string $modelLabel = 'Weekly Task Board';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('card')->label('Card')->required()->maxLength(180),
                Forms\Components\Select::make('weekday')->label('Weekday')->options(['mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu', 'fri' => 'Fri'])->required(),
                Forms\Components\Select::make('lane')->label('Lane')->options(['now' => 'Now', 'next' => 'Next', 'done' => 'Done'])->required(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('card')->label('Card')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('weekday')->label('Weekday')->badge()->searchable(),
                Tables\Columns\TextColumn::make('lane')->label('Lane')->badge()->searchable(),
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
