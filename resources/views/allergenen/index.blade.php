<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Overzicht Allergenen') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('allergenen.index') }}" class="mb-6 flex flex-wrap items-end gap-3">
                        <div>
                            <label for="allergeen_id" class="mb-1 block text-sm font-medium text-gray-700">Allergeen</label>
                            <select id="allergeen_id" name="allergeen_id" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Alle allergenen</option>
                                @foreach ($allergenen as $allergeen)
                                    <option value="{{ $allergeen->Id }}" @selected((string) $selectedAllergenId === (string) $allergeen->Id)>
                                        {{ $allergeen->Naam }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="inline-flex h-10 items-center rounded-md bg-gray-800 px-4 text-xs font-semibold uppercase tracking-widest text-white hover:bg-gray-700">
                            Maak selectie
                        </button>
                    </form>

                    @if ($productAllergenen->isEmpty())
                        <p>Er zijn geen producten met dit allergeen gevonden.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr class="text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                        <th scope="col" class="px-4 py-2">Naam product</th>
                                        <th scope="col" class="px-4 py-2">Naam allergeen</th>
                                        <th scope="col" class="px-4 py-2">Omschrijving</th>
                                        <th scope="col" class="px-4 py-2">Aantal aanwezig</th>
                                        <th scope="col" class="px-4 py-2 text-center">Info</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($productAllergenen as $productAllergeen)
                                        <tr>
                                            <td class="px-4 py-2">{{ $productAllergeen->product_name }}</td>
                                            <td class="px-4 py-2">{{ $productAllergeen->allergen_name }}</td>
                                            <td class="px-4 py-2">{{ $productAllergeen->allergen_description }}</td>
                                            <td class="px-4 py-2">{{ $productAllergeen->stock_count ?? '-' }}</td>
                                            <td class="px-4 py-2 text-center">
                                                <a
                                                    href="{{ route('allergenen.leverancier', ['product' => $productAllergeen->ProductId, 'allergeen_id' => $selectedAllergenId]) }}"
                                                    title="Leveranciersgegevens van {{ $productAllergeen->product_name }}"
                                                    aria-label="Leveranciersgegevens van {{ $productAllergeen->product_name }}"
                                                    class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700"
                                                >?</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $productAllergenen->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
