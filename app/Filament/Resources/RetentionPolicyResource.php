<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RetentionPolicyResource\Pages;
use App\Filament\Resources\RetentionPolicyResource\RelationManagers;
use App\Models\RetentionPolicy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Enums\RetentionPolicyEnum;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class RetentionPolicyResource extends Resource
{
    protected static ?string $model = RetentionPolicy::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('duration')
                    ->label('Duration(Thời hạn)')
                    ->numeric()
                    ->required(),

                Forms\Components\DatePicker::make('expiration_date')
                    ->label('ExpirationDate(Ngày hết hạn)')
                    ->nullable(),

                Forms\Components\Select::make('policy_type')
                    ->label('PolicyType(Loại chính sách)')
                    ->options([
                        'short_term' => RetentionPolicyEnum::SHORTTERM->value,
                        'long_term' => RetentionPolicyEnum::LONGTERM->value,
                ])->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('duration')->label('Duration(Thời hạn)'),
                Tables\Columns\TextColumn::make('expiration_date')->label('ExpirationDate(Ngày hết hạn)')->date(),
                Tables\Columns\TextColumn::make('policy_type')->label('PolicyType(Loại chính sách)'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    ExportBulkAction::make(),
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
            'index' => Pages\ListRetentionPolicies::route('/'),
            'create' => Pages\CreateRetentionPolicy::route('/create'),
            'edit' => Pages\EditRetentionPolicy::route('/{record}/edit'),
        ];
    }
}
