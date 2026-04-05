<?php

namespace App\Filament\Resources\StudentResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CoursesRelationManager extends RelationManager
{
    protected static string $relationship = 'courses';
    protected static ?string $recordTitleAttribute = 'name';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('course_id')
                    ->relationship('course', 'name')
                    ->required()
                    ->label('Course'),
                Forms\Components\TextInput::make('score')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->label('Score'),
                Forms\Components\DatePicker::make('enrollment_date')
                    ->required()
                    ->label('Enrollment Date'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                ->label('Name'),
                Tables\Columns\TextColumn::make('code')
                ->label('Code'),
                Tables\Columns\TextColumn::make('credits')
                ->label('Credits'),
                Tables\Columns\TextColumn::make('pivot.score')
                ->badge()
                ->color(fn(string $state): string => match(true) {
                    $state >= 80 => 'success',
                    $state >= 60 => 'warning',
                    default => 'danger',
                }),
              
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()->label('Enroll in Course')->preloadRecordSelect(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                ->form([
                    Forms\Components\TextInput::make('score')
                        ->required()
                        ->numeric()
                        ->label('Score'),
                ]),
                Tables\Actions\DetachAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
