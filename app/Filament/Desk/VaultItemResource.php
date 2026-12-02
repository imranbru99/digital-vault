<?php

namespace App\Filament\Desk;

use App\Filament\Desk\VaultItemResource\Pages;
use App\Models\VaultItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VaultItemResource extends Resource
{
    protected static ?string $model = VaultItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-lock-closed';

    protected static ?string $navigationLabel = 'Vault';

    protected static ?string $modelLabel = 'Digital Vault';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('item')->label('Item')->required()->maxLength(180),
                Forms\Components\Textarea::make('why')->label('Why it matters')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('heir')->label('Who else')->required()->maxLength(180),
                Forms\Components\DatePicker::make('checked_on')->label('Checked'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item')->label('Item')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('why')->label('Why it matters')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('heir')->label('Who else')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('checked_on')->label('Checked')->date()->sortable(),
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
