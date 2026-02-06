<div class="space-y-4">
    {{-- Category Tabs --}}
    <div class="border-b border-gray-200 dark:border-gray-700">
        <nav class="-mb-px flex space-x-4 overflow-x-auto" aria-label="Tabs">
            @foreach($categories as $category)
                <button
                    type="button"
                    wire:click="setActiveCategory('{{ $category['code'] }}')"
                    class="whitespace-nowrap py-3 px-4 border-b-2 font-medium text-sm transition-colors
                        {{ $activeCategory === $category['code'] 
                            ? 'border-primary-500 text-primary-600 dark:text-primary-400' 
                            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300' }}"
                >
                    {{ $category['name'] }}
                    @if(count($materials[$category['code']] ?? []) > 0)
                        <span class="ml-2 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-primary-100 bg-primary-600 rounded-full">
                            {{ count($materials[$category['code']]) }}
                        </span>
                    @endif
                </button>
            @endforeach
        </nav>
    </div>

    {{-- Material Input Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                Bahan Baku - {{ collect($categories)->firstWhere('code', $activeCategory)['name'] ?? '' }}
            </h3>
            <button
                type="button"
                wire:click="addMaterialRow('{{ $activeCategory }}')"
                class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
            >
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Baris
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-12">#</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kode</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama Material</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-24">Jumlah</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-20">Satuan</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-24">Mulai</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-24">Selesai</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-28">Paringas</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-28">Checker</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-16">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($materials[$activeCategory] ?? [] as $index => $row)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-3 py-2 text-sm text-gray-500 dark:text-gray-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-3 py-2">
                                <input
                                    type="text"
                                    wire:model.blur="materials.{{ $activeCategory }}.{{ $index }}.material_code"
                                    class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                                    placeholder="Kode"
                                >
                            </td>
                            <td class="px-3 py-2">
                                <select
                                    wire:change="updateMaterialFromSelect('{{ $activeCategory }}', {{ $index }}, $event.target.value)"
                                    class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                                >
                                    <option value="">-- Pilih Material --</option>
                                    @foreach($availableMaterials as $material)
                                        <option value="{{ $material['id'] }}" {{ ($row['material_id'] ?? '') == $material['id'] ? 'selected' : '' }}>
                                            {{ $material['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @if(empty($availableMaterials))
                                    <input
                                        type="text"
                                        wire:model.blur="materials.{{ $activeCategory }}.{{ $index }}.material_name"
                                        class="mt-1 block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                                        placeholder="Nama Manual"
                                    >
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <input
                                    type="number"
                                    step="0.01"
                                    wire:model.blur="materials.{{ $activeCategory }}.{{ $index }}.quantity"
                                    class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                                    placeholder="0"
                                >
                            </td>
                            <td class="px-3 py-2">
                                <input
                                    type="text"
                                    wire:model.blur="materials.{{ $activeCategory }}.{{ $index }}.unit"
                                    class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                                    placeholder="kg"
                                >
                            </td>
                            <td class="px-3 py-2">
                                <input
                                    type="time"
                                    wire:model.blur="materials.{{ $activeCategory }}.{{ $index }}.waktu_mulai"
                                    class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                                >
                            </td>
                            <td class="px-3 py-2">
                                <input
                                    type="time"
                                    wire:model.blur="materials.{{ $activeCategory }}.{{ $index }}.waktu_selesai"
                                    class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                                >
                            </td>
                            <td class="px-3 py-2">
                                <input
                                    type="text"
                                    wire:model.blur="materials.{{ $activeCategory }}.{{ $index }}.paringas"
                                    class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                                    placeholder="Paringas"
                                >
                            </td>
                            <td class="px-3 py-2">
                                <input
                                    type="text"
                                    wire:model.blur="materials.{{ $activeCategory }}.{{ $index }}.checker"
                                    class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                                    placeholder="Checker"
                                >
                            </td>
                            <td class="px-3 py-2">
                                <button
                                    type="button"
                                    wire:click="removeMaterialRow('{{ $activeCategory }}', {{ $index }})"
                                    wire:confirm="Yakin ingin menghapus baris ini?"
                                    class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-3 py-8 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                    <p class="text-sm">Belum ada material. Klik "Tambah Baris" untuk menambahkan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer with Save Button --}}
        <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600 flex justify-end">
            <button
                type="button"
                wire:click="saveMaterials"
                wire:loading.attr="disabled"
                wire:loading.class="opacity-50 cursor-not-allowed"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
            >
                <svg wire:loading wire:target="saveMaterials" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span wire:loading.remove wire:target="saveMaterials">Simpan Material</span>
                <span wire:loading wire:target="saveMaterials">Menyimpan...</span>
            </button>
        </div>
    </div>

    {{-- Summary Section --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Ringkasan Material</h4>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($categories as $category)
                @php $count = count($materials[$category['code']] ?? []); @endphp
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $category['name'] }}</div>
                    <div class="text-lg font-semibold text-gray-900 dark:text-white">{{ $count }} item</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
