<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Overzicht leverancier gegevens') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-4 text-sm text-gray-600">Product: {{ $product->Naam }}</p>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                    <th scope="col" class="px-4 py-2">Naam leverancier</th>
                                    <th scope="col" class="px-4 py-2">Contactpersoon</th>
                                    <th scope="col" class="px-4 py-2">Mobiel</th>
                                    <th scope="col" class="px-4 py-2">Stad</th>
                                    <th scope="col" class="px-4 py-2">Straat</th>
                                    <th scope="col" class="px-4 py-2">Huisnummer</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr>
                                    <td class="px-4 py-2">{{ $leverancier->Naam }}</td>
                                    <td class="px-4 py-2">{{ $leverancier->ContactPersoon }}</td>
                                    <td class="px-4 py-2">{{ $leverancier->Mobiel }}</td>
                                    @if ($leverancier->contact)
                                        <td class="px-4 py-2">{{ $leverancier->contact->Stad }}</td>
                                        <td class="px-4 py-2">{{ $leverancier->contact->Straatnaam }}</td>
                                        <td class="px-4 py-2">{{ $leverancier->contact->Huisnummer }}</td>
                                    @else
                                        <td colspan="3" class="px-4 py-2">Er zijn geen adresgegevens bekend</td>
                                    @endif
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        <a
                            href="{{ route('allergenen.index', ['allergeen_id' => $selectedAllergenId]) }}"
                            class="inline-flex h-10 items-center border border-gray-300 bg-white px-4 text-gray-700 hover:bg-gray-100"
                        >Terug naar overzicht allergenen</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
