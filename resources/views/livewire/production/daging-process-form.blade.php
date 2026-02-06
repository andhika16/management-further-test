<div class="space-y-6">
    {{-- Chillroom Section --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden">
        <div class="px-4 py-3 bg-blue-50 dark:bg-blue-900/20 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-200 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                Chillroom
            </h3>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Chillroom / Lokasi
                    </label>
                    <input
                        type="text"
                        wire:model.blur="chillroom"
                        class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                        placeholder="Contoh: Chillroom A"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Tanggal Daging Masuk
                    </label>
                    <input
                        type="datetime-local"
                        wire:model.blur="tgl_daging_masuk"
                        class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Tanggal Daging Keluar
                    </label>
                    <input
                        type="datetime-local"
                        wire:model.blur="tgl_daging_keluar"
                        class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                    >
                </div>
            </div>
            @if($this->chillroomDuration)
                <div class="mt-3 p-3 bg-blue-50 dark:bg-blue-900/30 rounded-lg">
                    <span class="text-sm text-blue-700 dark:text-blue-300">
                        <strong>Durasi di Chillroom:</strong> {{ $this->chillroomDuration }}
                    </span>
                </div>
            @endif
        </div>
    </div>

    {{-- Laska Autogrind Section --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden">
        <div class="px-4 py-3 bg-green-50 dark:bg-green-900/20 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-green-800 dark:text-green-200 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Laska Autogrind
            </h3>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Ukuran Hole Plate
                    </label>
                    <input
                        type="text"
                        wire:model.blur="laska_ukuran_hole_plate"
                        class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                        placeholder="Contoh: 3mm, 5mm, 8mm"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Jumlah Yang Digiling (kg)
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        wire:model.blur="laska_jumlah_digiling"
                        class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                        placeholder="0.00"
                    >
                </div>
            </div>
        </div>
    </div>

    {{-- Bowl Cutter Section --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden">
        <div class="px-4 py-3 bg-orange-50 dark:bg-orange-900/20 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-orange-800 dark:text-orange-200 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Bowl Cutter
            </h3>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Minyak (kg)
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        wire:model.blur="bowl_cutter_minyak"
                        class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                        placeholder="0.00"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Es (kg)
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        wire:model.blur="bowl_cutter_es"
                        class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                        placeholder="0.00"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Preforn (kg)
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        wire:model.blur="bowl_cutter_preforn"
                        class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                        placeholder="0.00"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Daging Yang Digiling (kg)
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        wire:model.blur="bowl_cutter_daging_digiling"
                        class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                        placeholder="0.00"
                    >
                </div>
            </div>

            {{-- Bowl Cutter Totals --}}
            @php
                $totalBowlCutter = ($bowl_cutter_minyak ?: 0) + ($bowl_cutter_es ?: 0) + ($bowl_cutter_preforn ?: 0) + ($bowl_cutter_daging_digiling ?: 0);
            @endphp
            @if($totalBowlCutter > 0)
                <div class="mt-3 p-3 bg-orange-50 dark:bg-orange-900/30 rounded-lg">
                    <span class="text-sm text-orange-700 dark:text-orange-300">
                        <strong>Total Bowl Cutter:</strong> {{ number_format($totalBowlCutter, 2) }} kg
                    </span>
                </div>
            @endif
        </div>
    </div>

    {{-- Time Tracking Section --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden">
        <div class="px-4 py-3 bg-purple-50 dark:bg-purple-900/20 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-purple-800 dark:text-purple-200 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Waktu Proses
            </h3>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Waktu Mulai
                    </label>
                    <input
                        type="time"
                        wire:model.blur="waktu_mulai"
                        class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Waktu Selesai
                    </label>
                    <input
                        type="time"
                        wire:model.blur="waktu_selesai"
                        class="block w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500"
                    >
                </div>
            </div>
        </div>
    </div>

    {{-- Save Button --}}
    <div class="flex justify-end">
        <button
            type="button"
            wire:click="saveDagingProcess"
            wire:loading.attr="disabled"
            wire:loading.class="opacity-50 cursor-not-allowed"
            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 shadow-sm"
        >
            <svg wire:loading wire:target="saveDagingProcess" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span wire:loading.remove wire:target="saveDagingProcess">
                <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Simpan Proses Daging
            </span>
            <span wire:loading wire:target="saveDagingProcess">Menyimpan...</span>
        </button>
    </div>
</div>
