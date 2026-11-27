<?php

namespace App\Http\Controllers;

use App\Models\Leverancier;
use App\Models\Magazijn;
use App\Models\Product;
use App\Models\ProductPerLeverancier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeverancierController extends Controller
{
    public function index(): View
    {
        $leveranciers = Leverancier::query()
            ->withCount(['leveringen as aantalProducten' => function ($query): void {
                $query->select(DB::raw('COUNT(DISTINCT ProductId)'));
            }])
            ->orderByDesc('aantalProducten')
            ->orderBy('Id')
            ->paginate(4)
            ->withQueryString();

        return view('leverancier.index', compact('leveranciers'));
    }

    public function detail(Leverancier $leverancier): View
    {
        $leverancier->load('contact');

        return view('leverancier.detail', compact('leverancier'));
    }

    public function edit(Leverancier $leverancier): View
    {
        $leverancier->load('contact');

        return view('leverancier.edit', compact('leverancier'));
    }

    public function update(Request $request, Leverancier $leverancier): RedirectResponse
    {
        $validated = $request->validate([
            'Naam' => ['required', 'string', 'max:100'],
            'ContactPersoon' => ['required', 'string', 'max:100'],
            'LeverancierNummer' => ['required', 'string', 'max:20'],
            'Mobiel' => ['required', 'string', 'max:15'],
            'Straatnaam' => ['required', 'string', 'max:150'],
            'Huisnummer' => ['required', 'string', 'max:20'],
            'Postcode' => ['required', 'string', 'max:10'],
            'Stad' => ['required', 'string', 'max:100'],
        ]);

        if ($leverancier->Naam === 'De Bron') {
            return redirect()->route('leverancier.detail', $leverancier)
                ->with('error', 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens');
        }

        DB::transaction(function () use ($leverancier, $validated): void {
            $leverancier->update([
                'Naam' => $validated['Naam'],
                'ContactPersoon' => $validated['ContactPersoon'],
                'LeverancierNummer' => $validated['LeverancierNummer'],
                'Mobiel' => $validated['Mobiel'],
            ]);

            $leverancier->contact()->updateOrCreate(
                ['Id' => $leverancier->ContactId],
                [
                    'Straatnaam' => $validated['Straatnaam'],
                    'Huisnummer' => $validated['Huisnummer'],
                    'Postcode' => $validated['Postcode'],
                    'Stad' => $validated['Stad'],
                ],
            );
        });

        return redirect()->route('leverancier.detail', $leverancier)
            ->with('success', 'De wijzigingen zijn doorgevoerd');
    }

    public function producten(Leverancier $leverancier): View
    {
        $producten = ProductPerLeverancier::with(['product.magazijn'])
            ->where('LeverancierId', $leverancier->Id)
            ->get()
            ->groupBy('ProductId')
            ->map(function ($groep) {
                return $groep->sortByDesc('DatumLevering')->first();
            })
            ->sortByDesc(function ($levering) {
                return $levering?->product?->magazijn?->AantalAanwezig ?? 0;
            })
            ->values();

        return view('leverancier.producten', [
            'leverancier' => $leverancier,
            'producten' => $producten,
            'noProducts' => $producten->isEmpty(),
        ]);
    }

    public function createLeveringForm(Leverancier $leverancier, Product $product): View
    {
        return view('leverancier.levering', [
            'leverancier' => $leverancier,
            'product' => $product,
        ]);
    }

    public function storeLevering(Request $request, Leverancier $leverancier, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'Aantal' => ['required', 'integer', 'min:1'],
            'DatumLevering' => ['nullable', 'date'],
            'DatumEerstVolgendeLevering' => ['nullable', 'date'],
        ]);

        if (! $product->IsActief) {
            return redirect()->route('leverancier.producten', $leverancier)
                ->with('error', 'Het product '.$product->Naam.' van de leverancier '.$leverancier->Naam.' wordt niet meer geproduceerd');
        }

        DB::transaction(function () use ($leverancier, $product, $validated): void {
            ProductPerLeverancier::create([
                'LeverancierId' => $leverancier->Id,
                'ProductId' => $product->Id,
                'DatumLevering' => $validated['DatumLevering'] ?? now()->toDateString(),
                'Aantal' => (int) $validated['Aantal'],
                'DatumEerstVolgendeLevering' => $validated['DatumEerstVolgendeLevering'] ?? null,
                'IsActief' => true,
                'Opmerking' => null,
            ]);

            $magazijn = Magazijn::firstOrNew(['ProductId' => $product->Id]);
            $magazijn->VerpakkingsEenheidInKilogram ??= 1;
            $magazijn->AantalAanwezig = ($magazijn->AantalAanwezig ?? 0) + (int) $validated['Aantal'];
            $magazijn->save();
        });

        return redirect()->route('leverancier.producten', $leverancier)
            ->with('success', 'Levering opgeslagen.');
    }
}
