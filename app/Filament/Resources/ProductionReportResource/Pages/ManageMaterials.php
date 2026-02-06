<?php

namespace App\Filament\Resources\ProductionReportResource\Pages;

use App\Filament\Resources\ProductionReportResource;
use App\Models\ProductionReport;
use Filament\Resources\Pages\Page;

class ManageMaterials extends Page
{
    protected static string $resource = ProductionReportResource::class;

    protected static string $view = 'filament.resources.production-report-resource.pages.manage-materials';

    public ProductionReport $record;

    public function mount($record): void
    {
        \Illuminate\Support\Facades\Log::info('ManageMaterials mounting record: ' . $record);
        $this->record = ProductionReport::findOrFail($record);
        \Illuminate\Support\Facades\Log::info('Record found: ' . $this->record->id);
    }

    public function getTitle(): string
    {
        return 'Input Material - ' . $this->record->batch_number;
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('back')
                ->label('Kembali')
                ->url(fn () => ProductionReportResource::getUrl('view', ['record' => $this->record]))
                ->icon('heroicon-o-arrow-left')
                ->color('gray'),
        ];
    }
}
