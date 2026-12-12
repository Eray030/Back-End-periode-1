<?php

namespace Tests\Feature;

use App\Models\Leverancier;
use App\Models\User;
use Database\Seeders\JaminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeverancierFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(JaminSeeder::class);
    }

    protected function loginUser(): void
    {
        $this->actingAs(User::factory()->create());
    }

    public function test_supplier_overview_lists_contact_persons_alphabetically(): void
    {
        $this->loginUser();

        $response = $this->get(route('leverancier.index'));

        $response->assertOk();
        $this->assertSame(
            ['Bert van Linge', 'Hom Ken', 'Jasper del Monte', 'Johan Nooij'],
            $response->viewData('leveranciers')->getCollection()->pluck('ContactPersoon')->all(),
        );
    }

    public function test_supplier_products_are_listed_alphabetically(): void
    {
        $this->loginUser();

        $response = $this->get(route('leverancier.producten', ['leverancier' => 1]));

        $response->assertOk();
        $this->assertSame(
            ['Honingdrop', 'Mintnopjes', 'Schoolkrijt'],
            $response->viewData('producten')->map(fn ($levering) => $levering->product->Naam)->all(),
        );
    }

    public function test_supplier_detail_page_shows_empty_state_when_no_products_have_been_delivered(): void
    {
        $this->loginUser();

        $response = $this->get(route('leverancier.producten', ['leverancier' => 6]));

        $response->assertOk();
        $response->assertSeeText('Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin');
    }

    public function test_product_delivery_can_be_added_to_stock(): void
    {
        $this->loginUser();

        $response = $this->post(route('leverancier.producten.levering.store', ['leverancier' => 1, 'product' => 1]), [
            'Aantal' => 25,
            'DatumLevering' => '2024-05-29',
        ]);

        $response->assertRedirect(route('leverancier.producten', ['leverancier' => 1]));
        $this->assertDatabaseHas('ProductPerLeverancier', [
            'LeverancierId' => 1,
            'ProductId' => 1,
            'Aantal' => 25,
        ]);
    }

    public function test_inactive_product_cannot_be_added_for_delivery(): void
    {
        $this->loginUser();

        $response = $this->post(route('leverancier.producten.levering.store', ['leverancier' => 4, 'product' => 10]), [
            'Aantal' => 30,
            'DatumLevering' => now()->toDateString(),
        ]);

        $response->assertSessionHas('error');
        $response->assertRedirect(route('leverancier.producten', ['leverancier' => 4]));
    }

    public function test_astra_sweets_supplier_details_can_be_updated(): void
    {
        $this->loginUser();

        $supplier = Leverancier::where('Naam', 'Astra Sweets')->firstOrFail();

        $response = $this->put(route('leverancier.update', $supplier), [
            'Naam' => 'Astra Sweets',
            'ContactPersoon' => 'Jasper del Monte',
            'LeverancierNummer' => 'L1029284315',
            'Mobiel' => '06-39398825',
            'Straat' => 'Den Dolderlaan',
            'Huisnummer' => '2',
            'Postcode' => '1067RC',
            'Stad' => 'Utrecht',
        ]);

        $response->assertRedirect(route('leverancier.detail', $supplier));
        $response->assertSessionHas('success', 'De wijzigingen zijn doorgevoerd');
        $this->assertDatabaseHas('Leverancier', [
            'Id' => $supplier->Id,
            'Mobiel' => '06-39398825',
        ]);
        $this->assertDatabaseHas('Contact', [
            'Id' => $supplier->ContactId,
            'Straat' => 'Den Dolderlaan',
        ]);
    }

    public function test_de_bron_supplier_details_show_technical_failure_and_are_not_changed(): void
    {
        $this->loginUser();

        $supplier = Leverancier::where('Naam', 'De Bron')->firstOrFail();

        $response = $this->put(route('leverancier.update', $supplier), [
            'Naam' => 'De Bron',
            'ContactPersoon' => 'Remco Veenstra',
            'LeverancierNummer' => 'L1023857736',
            'Mobiel' => '06-39398825',
            'Straat' => 'Leon van Bonstraat',
            'Huisnummer' => '213',
            'Postcode' => '145XC',
            'Stad' => 'Lunteren',
        ]);

        $response->assertRedirect(route('leverancier.detail', $supplier));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('Leverancier', [
            'Id' => $supplier->Id,
            'Mobiel' => '06-34291234',
        ]);
    }
}
