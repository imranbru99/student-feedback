<?php

namespace App\Filament\Books;

use App\Filament\Books\StudentFeedbackRecordResource\Pages;
use App\Models\StudentFeedbackRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StudentFeedbackRecordResource extends Resource
{
    protected static ?string $model = StudentFeedbackRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Student Feedback';

    protected static ?string $modelLabel = 'Student Feedback';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('student_code')->label('Student code')->required()->maxLength(180),
                Forms\Components\TextInput::make('course_name')->label('Course')->required()->maxLength(180),
                Forms\Components\DatePicker::make('enrolled_on')->label('Enrolled'),
                Forms\Components\DatePicker::make('session_on')->label('Session date'),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student_code')->label('Student code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('course_name')->label('Course')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('enrolled_on')->label('Enrolled')->date()->sortable(),
                Tables\Columns\TextColumn::make('session_on')->label('Session date')->date()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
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
