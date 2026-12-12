<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\JaminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllergenenOverzichtFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(JaminSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    public function test_overview_lists_allergen_products_in_product_id_order_with_four_rows_per_page(): void
    {
        $response = $this->get(route('allergenen.index'));

        $response->assertOk()
            ->assertSeeText('Overzicht Allergenen')
            ->assertSeeText('Maak selectie');

        $productAllergenen = $response->viewData('productAllergenen');

        $this->assertSame(4, $productAllergenen->count());
        $this->assertSame(13, $productAllergenen->total());
        $this->assertSame(
            ['Mintnopjes', 'Mintnopjes', 'Mintnopjes', 'Honingdrop'],
            $productAllergenen->getCollection()
                ->map(fn ($productAllergeen) => $productAllergeen->product_name)
                ->all(),
        );

        $allProductNames = [];
        foreach (range(1, 4) as $page) {
            $pageResponse = $this->get(route('allergenen.index', ['page' => $page]));
            $pageResponse->assertOk();
            array_push(
                $allProductNames,
                ...$pageResponse->viewData('productAllergenen')->getCollection()
                    ->map(fn ($productAllergeen) => $productAllergeen->product_name)
                    ->all(),
            );
        }

        $this->assertSame([
            'Mintnopjes',
            'Mintnopjes',
            'Mintnopjes',
            'Honingdrop',
            'Turtles',
            'Zoute Rijen',
            'Zoute Rijen',
            'Winegums',
            'Kruis Drop',
            'Zoute Ruitjes',
            'Zoute Ruitjes',
            'Zoute Ruitjes',
            'Drop Ninja’s',
        ], $allProductNames);
    }

    public function test_selecting_lactose_shows_only_products_with_lactose(): void
    {
        $response = $this->get(route('allergenen.index', ['allergeen_id' => 4]));

        $response->assertOk()
            ->assertSeeText('Honingdrop')
            ->assertSeeText('Kruis Drop')
            ->assertSeeText('Zoute Ruitjes')
            ->assertDontSeeText('Drop Ninja’s');

        $this->assertSame(3, $response->viewData('productAllergenen')->total());
    }

    public function test_supplier_information_is_shown_for_a_product(): void
    {
        $response = $this->get(route('allergenen.leverancier', [
            'product' => 12,
            'allergeen_id' => 4,
        ]));

        $response->assertOk()
            ->assertSeeText('De Bron')
            ->assertSeeText('Remco Veenstra')
            ->assertSeeText('Leon van Bonstraat')
            ->assertSeeText('Lunteren');
    }

    public function test_supplier_without_a_contact_address_shows_the_wireframe_message(): void
    {
        $response = $this->get(route('allergenen.leverancier', [
            'product' => 14,
            'allergeen_id' => 5,
        ]));

        $response->assertOk()
            ->assertSeeText('Hom Ken Food')
            ->assertSeeText('Hom Ken')
            ->assertSeeText('Er zijn geen adresgegevens bekend');
    }
}
