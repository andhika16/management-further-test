<?php

namespace App\Filament\Resources\ProductionReportResource\Pages;

use App\Filament\Resources\ProductionReportResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProductionReport extends CreateRecord
{
    protected static string $resource = ProductionReportResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        
        return $data;
    }
}
