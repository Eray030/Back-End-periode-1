<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use App\Models\Product;
use App\Models\ProductPerLeverancier;
use App\Repositories\AllergenenOverzichtRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AllergenenOverzichtController extends Controller
{
    public function index(Request $request, AllergenenOverzichtRepository $repository): View
    {
        $validated = $request->validate([
            'allergeen_id' => ['nullable', 'integer', 'exists:Allergeen,Id'],
        ]);

        $productAllergenen = $repository->paginate(
            isset($validated['allergeen_id']) ? (int) $validated['allergeen_id'] : null,
        );

        $allergenen = Allergeen::query()
            ->where('IsActief', true)
            ->orderBy('Naam')
            ->get();

        return view('allergenen.index', [
            'productAllergenen' => $productAllergenen,
            'allergenen' => $allergenen,
            'selectedAllergenId' => $validated['allergeen_id'] ?? '',
        ]);
    }

    public function leverancier(Request $request, Product $product): View
    {
        $validated = $request->validate([
            'allergeen_id' => ['nullable', 'integer', 'exists:Allergeen,Id'],
        ]);

        $levering = ProductPerLeverancier::query()
            ->with('leverancier.contact')
            ->where('ProductId', $product->Id)
            ->orderByDesc('DatumLevering')
            ->orderByDesc('Id')
            ->firstOrFail();

        return view('allergenen.leverancier', [
            'product' => $product,
            'leverancier' => $levering->leverancier,
            'selectedAllergenId' => $validated['allergeen_id'] ?? null,
        ]);
    }
}
