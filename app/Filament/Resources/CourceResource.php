<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourceResource\Pages;
use App\Filament\Resources\CourceResource\RelationManagers;
use App\Models\Cource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CourceResource extends Resource
{
    protected static ?string $model = Cource::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->label('Name'),
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->unique(ignoreRecord:true)
                    ->label('Code'),
                Forms\Components\TextInput::make('credits')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(6)
                    ->label('Credits'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                ->label('Name')
                ->searchable(),
                Tables\Columns\TextColumn::make('code')
                ->label('Code')
                ->searchable(),
                Tables\Columns\TextColumn::make('credits')
                ->label('Credits')
                ->searchable(),
                
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListCources::route('/'),
            'create' => Pages\CreateCource::route('/create'),
            'edit' => Pages\EditCource::route('/{record}/edit'),
        ];
    }
}
