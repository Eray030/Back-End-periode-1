<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Leverancier details</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 border border-green-200 bg-green-50 px-4 py-3 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success') || session('error'))
                <script>
                    setTimeout(function () {
                        window.location.href = "{{ route('leverancier.detail', $leverancier) }}";
                    }, 3000);
                </script>
            @endif

            <div class="bg-white border border-gray-200 p-6" style="box-shadow: none;">
                <h2 class="mb-5 text-2xl font-semibold text-gray-800">Leverancier Details</h2>

                <dl class="space-y-2 text-gray-800">
                    <div class="grid grid-cols-[180px_1fr] gap-3"><dt class="font-medium">Naam:</dt><dd>{{ $leverancier->Naam }}</dd></div>
                    <div class="grid grid-cols-[180px_1fr] gap-3"><dt class="font-medium">Contactpersoon:</dt><dd>{{ $leverancier->ContactPersoon }}</dd></div>
                    <div class="grid grid-cols-[180px_1fr] gap-3"><dt class="font-medium">Leveranciernummer:</dt><dd>{{ $leverancier->LeverancierNummer }}</dd></div>
                    <div class="grid grid-cols-[180px_1fr] gap-3"><dt class="font-medium">Mobiel:</dt><dd>{{ $leverancier->Mobiel }}</dd></div>
                    <div class="grid grid-cols-[180px_1fr] gap-3"><dt class="font-medium">Straatnaam:</dt><dd>{{ $leverancier->contact?->Straatnaam }}</dd></div>
                    <div class="grid grid-cols-[180px_1fr] gap-3"><dt class="font-medium">Huisnummer:</dt><dd>{{ $leverancier->contact?->Huisnummer }}</dd></div>
                    <div class="grid grid-cols-[180px_1fr] gap-3"><dt class="font-medium">Postcode:</dt><dd>{{ $leverancier->contact?->Postcode }}</dd></div>
                    <div class="grid grid-cols-[180px_1fr] gap-3"><dt class="font-medium">Stad:</dt><dd>{{ $leverancier->contact?->Stad }}</dd></div>
                </dl>

                <div class="mt-8 flex items-center justify-between gap-3">
                    <a href="{{ route('leverancier.edit', $leverancier) }}" class="inline-flex h-10 items-center border border-gray-300 bg-white px-4 text-gray-700 hover:bg-gray-100">Wijzig</a>
                    <div class="flex gap-3">
                        <a href="{{ route('leverancier.index') }}" class="inline-flex h-10 items-center border border-gray-300 bg-white px-4 text-gray-700 hover:bg-gray-100">Terug</a>
                        <a href="{{ route('dashboard') }}" class="inline-flex h-10 items-center border border-gray-300 bg-white px-4 text-gray-700 hover:bg-gray-100">Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
