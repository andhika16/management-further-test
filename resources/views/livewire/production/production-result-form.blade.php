<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Produk Section --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden">
            <div class="px-4 py-3 bg-indigo-50 dark:bg-indigo-900/20 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-indigo-800 dark:text-indigo-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    Produk
                </h3>
            </div>
            <div class="p-4">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Keterangan</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Berat (kg)</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            {{-- Mulai --}}
                            <tr>
                                <td class="px-3 py-2 text-sm font-medium text-gray-900 dark:text-white">Mulai</td>
                                <td class="px-3 py-2">
                                    <input type="number" step="0.01" wire:model.blur="produk.mulai.weight" class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500" placeholder="0.00">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="time" wire:model.blur="produk.mulai.time" class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500">
                                </td>
                            </tr>
                            {{-- Akhir --}}
                            <tr>
                                <td class="px-3 py-2 text-sm font-medium text-gray-900 dark:text-white">Akhir</td>
                                <td class="px-3 py-2">
                                    <input type="number" step="0.01" wire:model.blur="produk.akhir.weight" class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500" placeholder="0.00">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="time" wire:model.blur="produk.akhir.time" class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500">
                                </td>
                            </tr>
                            {{-- Total --}}
                            <tr class="bg-gray-50 dark:bg-gray-700/50">
                                <td class="px-3 py-2 text-sm font-bold text-gray-900 dark:text-white">Total</td>
                                <td class="px-3 py-2">
                                    <input type="number" step="0.01" wire:model.blur="produk.total.weight" class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 font-bold" placeholder="0.00">
                                </td>
                                <td class="px-3 py-2 text-xs text-gray-500 dark:text-gray-400 italic">Auto-sum optional</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Batter Section --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden">
            <div class="px-4 py-3 bg-yellow-50 dark:bg-yellow-900/20 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-yellow-800 dark:text-yellow-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                    Batter
                </h3>
            </div>
            <div class="p-4">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Keterangan</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Berat (kg)</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            {{-- Mulai --}}
                            <tr>
                                <td class="px-3 py-2 text-sm font-medium text-gray-900 dark:text-white">Mulai</td>
                                <td class="px-3 py-2">
                                    <input type="number" step="0.01" wire:model.blur="batter.mulai.weight" class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500" placeholder="0.00">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="time" wire:model.blur="batter.mulai.time" class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500">
                                </td>
                            </tr>
                            {{-- Akhir --}}
                            <tr>
                                <td class="px-3 py-2 text-sm font-medium text-gray-900 dark:text-white">Akhir</td>
                                <td class="px-3 py-2">
                                    <input type="number" step="0.01" wire:model.blur="batter.akhir.weight" class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500" placeholder="0.00">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="time" wire:model.blur="batter.akhir.time" class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500">
                                </td>
                            </tr>
                            {{-- Total --}}
                            <tr class="bg-gray-50 dark:bg-gray-700/50">
                                <td class="px-3 py-2 text-sm font-bold text-gray-900 dark:text-white">Total</td>
                                <td class="px-3 py-2">
                                    <input type="number" step="0.01" wire:model.blur="batter.total.weight" class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 font-bold" placeholder="0.00">
                                </td>
                                <td class="px-3 py-2 text-xs text-gray-500 dark:text-gray-400 italic">Auto-sum optional</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Save Button --}}
    <div class="flex justify-end">
        <button
            type="button"
            wire:click="saveResults"
            wire:loading.attr="disabled"
            wire:loading.class="opacity-50 cursor-not-allowed"
            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 shadow-sm"
        >
            <svg wire:loading wire:target="saveResults" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span wire:loading.remove wire:target="saveResults">
                <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Simpan Hasil Produksi
            </span>
            <span wire:loading wire:target="saveResults">Menyimpan...</span>
        </button>
    </div>
</div>
