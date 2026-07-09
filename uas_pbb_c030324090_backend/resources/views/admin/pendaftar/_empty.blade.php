<div class="flex flex-col items-center justify-center py-12 text-center">
    <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mb-3">
        <svg class="w-7 h-7 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
    </div>
    <h4 class="text-gray-600 font-semibold text-sm mb-0.5">Data {{ $tab }} Belum Diisi</h4>
    <p class="text-gray-400 text-xs">Pendaftar belum mengisi formulir {{ strtolower($tab) }}.</p>
</div>
