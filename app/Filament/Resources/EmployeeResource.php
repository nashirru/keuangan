<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmployeeResource\Pages;
use App\Models\Employee;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EmployeeResource extends Resource
{
    protected static ?string $model = Employee::class;

    protected static ?string $navigationIcon = "heroicon-o-users";

    protected static ?string $navigationGroup = "Master Data";

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make("name")
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make("position")
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make("department")
                    ->maxLength(255),
                Forms\Components\TextInput::make("base_salary")
                    ->numeric()
                    ->required()
                    ->default(0),
                Forms\Components\DatePicker::make("join_date")
                    ->required(),
                Forms\Components\Select::make("status")
                    ->options([
                        "active" => "Aktif",
                        "inactive" => "Nonaktif",
                    ])
                    ->required()
                    ->default("active"),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("name")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("position")
                    ->searchable(),
                Tables\Columns\TextColumn::make("department")
                    ->searchable(),
                Tables\Columns\TextColumn::make("base_salary")
                    ->moneyIdr()
                    ->sortable(),
                Tables\Columns\TextColumn::make("join_date")
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make("status")
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        "active" => "success",
                        "inactive" => "danger",
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        "active" => "Aktif",
                        "inactive" => "Nonaktif",
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make("status")
                    ->options([
                        "active" => "Aktif",
                        "inactive" => "Nonaktif",
                    ]),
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
            "index" => Pages\ManageEmployees::route("/"),
        ];
    }
}
