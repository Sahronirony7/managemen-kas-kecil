<x-filament::widget>
    <x-filament::card>
        <div class="text-center">
            <h2 class="text-lg font-semibold text-gray-600">
                Saldo Kas Kecil
            </h2>

            <p class="text-3xl font-bold text-success-600 mt-2">
                Rp {{ number_format(\App\Models\CashBalance::first()?->balance ?? 0, 0, ',', '.') }}
            </p>
        </div>
    </x-filament::card>
</x-filament::widget>
