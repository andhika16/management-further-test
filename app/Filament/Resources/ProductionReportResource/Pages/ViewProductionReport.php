<?php

namespace App\Filament\Resources\ProductionReportResource\Pages;

use App\Enums\ReportStatus;
use App\Filament\Resources\ProductionReportResource;
use Filament\Actions;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewProductionReport extends ViewRecord
{
    protected static string $resource = ProductionReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('materials')
                ->label('Input Material')
                ->icon('heroicon-o-beaker')
                ->color('info')
                ->url(fn () => ProductionReportResource::getUrl('materials', ['record' => $this->record])),
            Actions\EditAction::make()
                ->visible(fn () => $this->record->canEdit()),
            Actions\Action::make('submit')
                ->label('Submit for Approval')
                ->icon('heroicon-o-paper-airplane')
                ->color('primary')
                ->requiresConfirmation()
                ->visible(fn () => $this->record->status === ReportStatus::DRAFT)
                ->action(fn () => $this->record->submit()),
            Actions\Action::make('approve')
                ->label('Approve')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn () => $this->record->canApprove())
                ->action(fn () => $this->record->approve(auth()->user())),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Header Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('batch_number')
                            ->label('Nomor Batch'),
                        Infolists\Components\TextEntry::make('product.name')
                            ->label('Produk'),
                        Infolists\Components\TextEntry::make('line.name')
                            ->label('Line Produksi'),
                        Infolists\Components\TextEntry::make('production_date')
                            ->label('Tanggal Produksi')
                            ->date('d F Y'),
                        Infolists\Components\TextEntry::make('shift')
                            ->label('Shift')
                            ->badge(),
                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (ReportStatus $state): string => $state->color()),
                    ])->columns(3),

                Infolists\Components\Section::make('Metrics')
                    ->schema([
                        Infolists\Components\TextEntry::make('yield_meat')
                            ->label('Yield Meat')
                            ->suffix('%'),
                        Infolists\Components\TextEntry::make('total_meat')
                            ->label('Total Meat')
                            ->suffix('%'),
                        Infolists\Components\TextEntry::make('reject_percentage')
                            ->label('Reject')
                            ->suffix('%'),
                    ])->columns(3),

                Infolists\Components\Section::make('Audit Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('creator.name')
                            ->label('Dibuat Oleh'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Dibuat Pada')
                            ->dateTime('d F Y H:i'),
                        Infolists\Components\TextEntry::make('approver.name')
                            ->label('Disetujui Oleh')
                            ->visible(fn ($record) => $record->approved_by !== null),
                        Infolists\Components\TextEntry::make('approved_at')
                            ->label('Disetujui Pada')
                            ->dateTime('d F Y H:i')
                            ->visible(fn ($record) => $record->approved_at !== null),
                        Infolists\Components\TextEntry::make('notes')
                            ->label('Catatan')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('rejection_reason')
                            ->label('Alasan Reject')
                            ->columnSpanFull()
                            ->visible(fn ($record) => $record->rejection_reason !== null),
                    ])->columns(2),
            ]);
    }
}
