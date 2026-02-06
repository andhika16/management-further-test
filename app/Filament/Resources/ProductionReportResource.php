<?php

namespace App\Filament\Resources;

use App\Enums\ReportStatus;
use App\Filament\Resources\ProductionReportResource\Pages;
use App\Models\ProductionReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductionReportResource extends Resource
{
    protected static ?string $model = ProductionReport::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Production';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Laporan Produksi';

    protected static ?string $pluralModelLabel = 'Laporan Produksi';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['product', 'line', 'creator']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Header Information')
                    ->schema([
                        Forms\Components\Select::make('product_id')
                            ->label('Produk')
                            ->relationship('product', 'name')
                            ->required()
                            ->preload()
                            ->searchable(),
                        Forms\Components\Select::make('line_id')
                            ->label('Line Produksi')
                            ->relationship('line', 'name')
                            ->required()
                            ->preload(),
                        Forms\Components\DatePicker::make('production_date')
                            ->label('Tanggal Produksi')
                            ->required()
                            ->default(now()),
                        Forms\Components\TextInput::make('batch_number')
                            ->label('Nomor Batch')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(100),
                        Forms\Components\Select::make('shift')
                            ->label('Shift')
                            ->options([
                                '1' => 'Shift 1',
                                '2' => 'Shift 2',
                                '3' => 'Shift 3',
                            ])
                            ->required(),
                    ])->columns(3),

                Forms\Components\Section::make('Metrics')
                    ->schema([
                        Forms\Components\TextInput::make('yield_meat')
                            ->label('Yield Meat (%)')
                            ->numeric()
                            ->step(0.01)
                            ->suffix('%'),
                        Forms\Components\TextInput::make('total_meat')
                            ->label('Total Meat (%)')
                            ->numeric()
                            ->step(0.01)
                            ->suffix('%'),
                        Forms\Components\TextInput::make('reject_percentage')
                            ->label('Reject (%)')
                            ->numeric()
                            ->step(0.01)
                            ->suffix('%'),
                    ])->columns(3),

                Forms\Components\Section::make('Status & Notes')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options(ReportStatus::options())
                            ->default(ReportStatus::DRAFT->value)
                            ->disabled(fn (string $context) => $context !== 'create'),
                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('batch_number')
                    ->label('Batch')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produk')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('line.name')
                    ->label('Line')
                    ->sortable(),
                Tables\Columns\TextColumn::make('production_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('shift')
                    ->label('Shift')
                    ->badge(),
                Tables\Columns\TextColumn::make('yield_meat')
                    ->label('Yield')
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (ReportStatus $state): string => $state->color()),
                Tables\Columns\TextColumn::make('creator.name')
                    ->label('Dibuat Oleh')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('production_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(ReportStatus::options()),
                Tables\Filters\SelectFilter::make('product_id')
                    ->label('Produk')
                    ->relationship('product', 'name'),
                Tables\Filters\SelectFilter::make('line_id')
                    ->label('Line')
                    ->relationship('line', 'name'),
                Tables\Filters\Filter::make('production_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('production_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('production_date', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->visible(fn (ProductionReport $record): bool => $record->canEdit()),
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (ProductionReport $record): bool => $record->canApprove())
                    ->action(fn (ProductionReport $record) => $record->approve(auth()->user())),
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Alasan Reject')
                            ->required(),
                    ])
                    ->visible(fn (ProductionReport $record): bool => $record->canApprove())
                    ->action(fn (ProductionReport $record, array $data) => $record->reject(auth()->user(), $data['rejection_reason'])),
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
            'index' => Pages\ListProductionReports::route('/'),
            'create' => Pages\CreateProductionReport::route('/create'),
            'view' => Pages\ViewProductionReport::route('/{record}'),
            'edit' => Pages\EditProductionReport::route('/{record}/edit'),
            'materials' => Pages\ManageMaterials::route('/{record}/materials'),
        ];
    }
}
