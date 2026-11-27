<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Wijzig leveranciergegevens</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 p-6" style="box-shadow: none;">
                <h2 class="mb-5 text-2xl font-semibold text-gray-800">Wijzig Leveranciergegevens</h2>

                @if ($errors->any())
                    <div class="mb-4 border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                        Controleer de ingevulde velden.
                    </div>
                @endif

                <form method="POST" action="{{ route('leverancier.update', $leverancier) }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-3">
                        @foreach ([
                            'Naam' => ['Naam', $leverancier->Naam],
                            'ContactPersoon' => ['Contactpersoon', $leverancier->ContactPersoon],
                            'LeverancierNummer' => ['Leveranciernummer', $leverancier->LeverancierNummer],
                            'Mobiel' => ['Mobiel', $leverancier->Mobiel],
                            'Straatnaam' => ['Straatnaam', $leverancier->contact?->Straatnaam],
                            'Huisnummer' => ['Huisnummer', $leverancier->contact?->Huisnummer],
                            'Postcode' => ['Postcode', $leverancier->contact?->Postcode],
                            'Stad' => ['Stad', $leverancier->contact?->Stad],
                        ] as $field => [$label, $value])
                            <div class="grid grid-cols-[180px_1fr] items-center gap-3">
                                <label for="{{ $field }}" class="font-medium text-gray-800">{{ $label }}:</label>
                                <input id="{{ $field }}" name="{{ $field }}" type="text" value="{{ old($field, $value) }}" class="h-10 w-full border border-gray-300 bg-white px-3 text-gray-800 focus:border-gray-400 focus:outline-none focus:ring-0" style="box-shadow: none; border-radius: 0;" required>
                            </div>
                            @error($field)
                                <p class="ml-[192px] text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        @endforeach
                    </div>

                    <div class="mt-8 flex items-center justify-between gap-3">
                        <button type="submit" class="inline-flex h-10 items-center border border-gray-300 bg-white px-5 text-gray-700 hover:bg-gray-100">Sla op</button>
                        <div class="flex gap-3">
                            <a href="{{ route('leverancier.detail', $leverancier) }}" class="inline-flex h-10 items-center border border-gray-300 bg-white px-4 text-gray-700 hover:bg-gray-100">Terug</a>
                            <a href="{{ route('dashboard') }}" class="inline-flex h-10 items-center border border-gray-300 bg-white px-4 text-gray-700 hover:bg-gray-100">Home</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
