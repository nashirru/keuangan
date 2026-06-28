<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AccountResource\Pages;
use App\Models\Account;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AccountResource extends Resource
{
    protected static ?string $model = Account::class;

    protected static ?string $navigationIcon = "heroicon-o-banknotes";

    protected static ?string $navigationGroup = "Master Data";

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make("name")
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make("type")
                    ->options([
                        "cash" => "Kas",
                        "bank" => "Bank",
                    ])
                    ->required(),
                Forms\Components\TextInput::make("balance")
                    ->numeric()
                    ->required()
                    ->default(0),
                Forms\Components\Textarea::make("description")
                    ->maxLength(65535)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make("name")
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make("type")
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        "cash" => "success",
                        "bank" => "info",
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        "cash" => "Kas",
                        "bank" => "Bank",
                    }),
                Tables\Columns\TextColumn::make("balance")
                    ->moneyIdr()
                    ->sortable(),
                Tables\Columns\TextColumn::make("created_at")
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make("type")
                    ->options([
                        "cash" => "Kas",
                        "bank" => "Bank",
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
            "index" => Pages\ManageAccounts::route("/"),
        ];
    }
}
