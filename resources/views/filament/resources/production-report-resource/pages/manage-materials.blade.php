<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Report Info Card --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 p-4">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Batch</span>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $record->batch_number }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Produk</span>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $record->product?->name ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Line</span>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $record->line?->name ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Tanggal</span>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $record->production_date->format('d M Y') }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Shift</span>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $record->shift }}</p>
                </div>
            </div>
        </div>

        {{-- Daging Process Form --}}
        <livewire:production.daging-process-form :reportId="$record->id" />

        {{-- Material Input Form Livewire Component --}}
        <livewire:production.material-input-form :reportId="$record->id" />

        {{-- Production Result Form --}}
        <livewire:production.production-result-form :reportId="$record->id" />
    </div>
</x-filament-panels::page>
