<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmationMail;
use App\Models\Medication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MediExpressWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_displays_medications(): void
    {
        Medication::factory()->create(['name' => 'Doliprane 1000mg']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Medi-Express')
            ->assertSee('Votre panier')
            ->assertSee('Doliprane 1000mg');
    }

    public function test_customer_can_place_order_and_track_it(): void
    {
        Mail::fake();

        $med = Medication::factory()->create([
            'name' => 'Vitamine D3',
            'price' => 5.50,
            'stock_quantity' => 12,
        ]);

        $response = $this->post('/checkout', [
            'customer_name' => 'Bertrand Ona',
            'customer_phone' => '+33 6 12 34 56 78',
            'customer_email' => 'bertrandona@gmail.com',
            'delivery_address' => '12 Rue de la République',
            'delivery_city' => 'Paris',
            'payment_method' => 'cash_on_delivery',
            'items' => [
                ['medication_id' => $med->id, 'quantity' => 2],
            ],
        ]);

        $response->assertRedirect();
        $location = $response->headers->get('Location');

        $this->get($location)
            ->assertOk()
            ->assertSee('Commande confirmée !')
            ->assertSee('bertrandona@gmail.com')
            ->assertSee('Vitamine D3');

        $this->assertSame(10, $med->fresh()->stock_quantity);
        Mail::assertSent(OrderConfirmationMail::class, fn ($mail) => $mail->hasTo('bertrandona@gmail.com'));

        $orderNumber = basename(parse_url($location, PHP_URL_PATH));

        $this->get("/suivi?code={$orderNumber}")
            ->assertOk()
            ->assertSee($orderNumber)
            ->assertSee('Vitamine D3');
    }

    public function test_admin_dashboard_displays_and_creates_medication_and_order(): void
    {
        $this->get('/admin')
            ->assertOk()
            ->assertSee('Catalogue des médicaments');

        $this->post('/medications', [
            'sku' => 'MED-WEB-01',
            'name' => 'Spasfon 80mg',
            'category' => 'Antispasmodique',
            'price' => 4.20,
            'stock_quantity' => 15,
            'requires_prescription' => false,
        ])->assertRedirect(route('medi-express.admin'));

        $medication = Medication::query()->where('sku', 'MED-WEB-01')->firstOrFail();

        $this->post('/orders', [
            'customer_name' => 'Emma Laurent',
            'customer_phone' => '+33 6 44 55 66 77',
            'delivery_address' => '10 Rue Victor Hugo',
            'delivery_city' => 'Paris',
            'payment_method' => 'cash_on_delivery',
            'items' => [
                ['medication_id' => $medication->id, 'quantity' => 2],
            ],
        ])->assertRedirect(route('medi-express.admin'));

        $this->assertDatabaseHas('orders', ['customer_name' => 'Emma Laurent']);
        $this->assertSame(13, $medication->fresh()->stock_quantity);
    }

    public function test_can_register_blood_donor_and_submit_prescription(): void
    {
        $this->post('/don-de-sang', [
            'name' => 'Lucie Ndong',
            'blood_type' => 'O-',
            'phone' => '+241 07 88 99 00',
            'zone' => 'Akanda',
            'availability' => 'Urgences uniquement',
            'consent' => '1',
        ])->assertRedirect(route('storefront.index'));

        $this->assertDatabaseHas('blood_donors', [
            'name' => 'Lucie Ndong',
            'blood_type' => 'O-',
        ]);

        $this->post('/ordonnances', [
            'doctor_name' => 'Dr. Jean Mba',
            'prescribed_at' => now()->toDateString(),
            'medications_text' => 'Amoxicilline 500mg x2',
        ])->assertRedirect(route('storefront.index'));

        $this->assertDatabaseHas('prescriptions', [
            'doctor_name' => 'Dr. Jean Mba',
        ]);
    }
}
