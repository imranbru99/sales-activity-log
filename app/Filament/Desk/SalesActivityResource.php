<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SalesActivityResource\Pages;
use App\Models\SalesActivity;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalesActivityResource extends Resource
{
    protected static ?string $model = SalesActivity::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Activity';

    protected static ?string $modelLabel = 'Sales Activity Log';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account')->label('Account')->required()->maxLength(180),
                Forms\Components\Select::make('kind')->label('Kind')->options(['call' => 'Call', 'visit' => 'Visit', 'note' => 'Note', 'email' => 'Email'])->required(),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
                Forms\Components\Textarea::make('summary')->label('Summary')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kind')->label('Kind')->badge()->searchable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('summary')->label('Summary')->limit(40)->toggleable(),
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
