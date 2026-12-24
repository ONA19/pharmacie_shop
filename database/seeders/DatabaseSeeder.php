<?php

namespace Database\Seeders;

use App\Enums\DeliveryStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\BloodDonor;
use App\Models\Delivery;
use App\Models\Medication;
use App\Models\Order;
use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@medi-express.local'],
            [
                'name' => 'Dr. Nadia Benali',
                'phone' => '+33 6 10 20 30 40',
                'address' => '12 Rue de la République, 75001 Paris',
                'role' => UserRole::Admin,
                'password' => Hash::make('password'),
            ]
        );

        $pharmacist = User::query()->firstOrCreate(
            ['email' => 'pharmacien@medi-express.local'],
            [
                'name' => 'Dr. Marc Laurent',
                'phone' => '+33 6 11 22 33 44',
                'address' => '12 Rue de la République, 75001 Paris',
                'role' => UserRole::Pharmacist,
                'password' => Hash::make('password'),
            ]
        );

        $courier = User::query()->firstOrCreate(
            ['email' => 'livreur@medi-express.local'],
            [
                'name' => 'Karim Haddad',
                'phone' => '+33 6 55 44 33 22',
                'address' => 'Hub Livraison Nord, 75018 Paris',
                'role' => UserRole::Courier,
                'password' => Hash::make('password'),
            ]
        );

        $customer = User::query()->firstOrCreate(
            ['email' => 'client@medi-express.local'],
            [
                'name' => 'Claire Moreau',
                'phone' => '+33 6 77 88 99 00',
                'address' => '45 Avenue Jean Jaurès, 75019 Paris',
                'role' => UserRole::Customer,
                'password' => Hash::make('password'),
            ]
        );

        $catalog = [
            [
                'sku' => 'MED-DOLI-1000',
                'name' => 'Doliprane 1000mg',
                'generic_name' => 'Paracétamol',
                'category' => 'Antalgique',
                'dosage' => '1000mg',
                'form' => 'Comprimé',
                'description' => 'Traitement symptomatique des douleurs légères à modérées et de la fièvre.',
                'price' => 2.18,
                'stock_quantity' => 145,
                'low_stock_threshold' => 20,
                'requires_prescription' => false,
                'expires_at' => now()->addMonths(24)->toDateString(),
                'manufacturer' => 'Opella / Sanofi',
                'image_path' => 'images/medications/doliprane.png',
            ],
            [
                'sku' => 'MED-IBUP-400',
                'name' => 'Ibuprofène 400mg',
                'generic_name' => 'Ibuprofène',
                'category' => 'Anti-inflammatoire',
                'dosage' => '400mg',
                'form' => 'Comprimé',
                'description' => 'Anti-inflammatoire non stéroïdien contre douleurs musculaires et fièvre.',
                'price' => 3.50,
                'stock_quantity' => 88,
                'low_stock_threshold' => 15,
                'requires_prescription' => false,
                'expires_at' => now()->addMonths(18)->toDateString(),
                'manufacturer' => 'Biogaran',
            ],
            [
                'sku' => 'MED-AMOX-500',
                'name' => 'Amoxicilline 500mg',
                'generic_name' => 'Amoxicilline',
                'category' => 'Antibiotique',
                'dosage' => '500mg',
                'form' => 'Gélule',
                'description' => 'Antibiotique bêta-lactamine réservé aux infections bactériennes sur ordonnance.',
                'price' => 6.40,
                'stock_quantity' => 8,
                'low_stock_threshold' => 12,
                'requires_prescription' => true,
                'expires_at' => now()->addMonths(14)->toDateString(),
                'manufacturer' => 'Sandoz',
            ],
            [
                'sku' => 'MED-VENT-100',
                'name' => 'Ventoline 100µg',
                'generic_name' => 'Salbutamol',
                'category' => 'Respiratoire',
                'dosage' => '100µg/dose',
                'form' => 'Spray',
                'description' => 'Bronchodilatateur en aérosol-doseur pour soulager les crises d\'asthme.',
                'price' => 4.20,
                'stock_quantity' => 6,
                'low_stock_threshold' => 10,
                'requires_prescription' => true,
                'expires_at' => now()->addMonths(11)->toDateString(),
                'manufacturer' => 'GSK',
            ],
            [
                'sku' => 'MED-VITD-100K',
                'name' => 'Vitamine D3 100 000 UI',
                'generic_name' => 'Cholécalciférol',
                'category' => 'Vitamines',
                'dosage' => '100 000 UI',
                'form' => 'Ampoule',
                'description' => 'Supplémentation en vitamine D pour soutenir l\'immunité et la santé osseuse.',
                'price' => 5.80,
                'stock_quantity' => 64,
                'low_stock_threshold' => 15,
                'requires_prescription' => false,
                'expires_at' => now()->addMonths(30)->toDateString(),
                'manufacturer' => 'Crinex',
            ],
            [
                'sku' => 'MED-SERP-40',
                'name' => 'Sérum Physiologique',
                'generic_name' => 'Chlorure de sodium 0,9%',
                'category' => 'Hygiène',
                'dosage' => '5ml × 40',
                'form' => 'Unidose',
                'description' => 'Solution stérile pour le lavage nasal et oculaire quotidien.',
                'price' => 3.90,
                'stock_quantity' => 112,
                'low_stock_threshold' => 25,
                'requires_prescription' => false,
                'expires_at' => now()->addMonths(36)->toDateString(),
                'manufacturer' => 'Gilbert',
            ],
            [
                'sku' => 'MED-CETI-10',
                'name' => 'Cétirizine 10mg',
                'generic_name' => 'Cétirizine dichlorhydrate',
                'category' => 'Allergie',
                'dosage' => '10mg',
                'form' => 'Comprimé',
                'description' => 'Antihistaminique pour rhinite allergique saisonnière et urticaire.',
                'price' => 4.95,
                'stock_quantity' => 52,
                'low_stock_threshold' => 10,
                'requires_prescription' => false,
                'expires_at' => now()->addMonths(22)->toDateString(),
                'manufacturer' => 'Mylan',
            ],
            [
                'sku' => 'MED-OMEP-20',
                'name' => 'Oméprazole 20mg',
                'generic_name' => 'Oméprazole',
                'category' => 'Gastro-entérologie',
                'dosage' => '20mg',
                'form' => 'Gélule',
                'description' => 'Inhibiteur de la pompe à protons contre le reflux gastro-œsophagien.',
                'price' => 7.30,
                'stock_quantity' => 41,
                'low_stock_threshold' => 10,
                'requires_prescription' => true,
                'expires_at' => now()->addMonths(19)->toDateString(),
                'manufacturer' => 'Zentiva',
            ],
        ];

        $medications = collect($catalog)->mapWithKeys(function (array $data) {
            $medication = Medication::query()->firstOrCreate(
                ['sku' => $data['sku']],
                $data + ['is_active' => true]
            );

            return [$data['sku'] => $medication];
        });

        foreach ([
            ['slug' => 'centrale', 'name' => 'Pharmacie Centrale', 'distance_label' => '0.8 km', 'address' => 'Av. du Gouverneur Général, LBV', 'is_open' => true, 'is_24h' => false, 'rating' => 4.9, 'reviews_count' => 142],
            ['slug' => 'port', 'name' => 'Pharmacie du Port', 'distance_label' => '1.2 km', 'address' => 'Bd du Bord de Mer, LBV', 'is_open' => true, 'is_24h' => true, 'rating' => 4.7, 'reviews_count' => 98],
            ['slug' => 'angondje', 'name' => 'Pharmacie Angondjé', 'distance_label' => '2.1 km', 'address' => 'Carrefour Angondjé, LBV', 'is_open' => true, 'is_24h' => false, 'rating' => 4.8, 'reviews_count' => 115],
            ['slug' => 'akanda', 'name' => 'Pharmacie Akanda', 'distance_label' => '3.5 km', 'address' => 'Route de Ntoum, Akanda', 'is_open' => false, 'is_24h' => false, 'rating' => 4.6, 'reviews_count' => 67],
            ['slug' => 'lalala', 'name' => 'Pharmacie Lalala', 'distance_label' => '1.8 km', 'address' => 'Quartier Lalala, LBV', 'is_open' => true, 'is_24h' => true, 'rating' => 4.5, 'reviews_count' => 88],
        ] as $pharma) {
            Pharmacy::query()->firstOrCreate(['slug' => $pharma['slug']], $pharma);
        }

        if (! BloodDonor::query()->exists()) {
            foreach ([
                ['name' => 'Marie Obiang', 'blood_type' => 'O-', 'zone' => 'Libreville Centre', 'availability' => 'Urgences uniquement', 'phone' => '+241 07 12 34 56'],
                ['name' => 'Jean Mba', 'blood_type' => 'AB+', 'zone' => 'Angondjé', 'availability' => 'Week-ends', 'phone' => '+241 06 98 76 54'],
                ['name' => 'Sophie Nze', 'blood_type' => 'O+', 'zone' => 'Akanda', 'availability' => 'Toujours disponible', 'phone' => '+241 07 55 44 33'],
                ['name' => 'Paul Moussavou', 'blood_type' => 'A+', 'zone' => 'Owendo', 'availability' => 'Semaine en journée', 'phone' => '+241 06 11 22 33'],
                ['name' => 'Claire Boundono', 'blood_type' => 'B+', 'zone' => 'Libreville Centre', 'availability' => 'Week-ends', 'phone' => '+241 07 66 77 88'],
                ['name' => 'André Kombila', 'blood_type' => 'O-', 'zone' => 'Angondjé', 'availability' => 'Urgences uniquement', 'phone' => '+241 06 99 88 77'],
            ] as $donor) {
                BloodDonor::query()->create($donor + ['is_available' => true]);
            }
        }

        if (Order::query()->exists()) {
            return;
        }

        $ordersSeed = [
            [
                'order_number' => 'ME-20261223-A1001',
                'user_id' => $customer->id,
                'customer_name' => $customer->name,
                'customer_phone' => $customer->phone,
                'customer_email' => $customer->email,
                'delivery_address' => $customer->address,
                'delivery_city' => 'Paris',
                'delivery_notes' => 'Interphone B12, 3e étage.',
                'status' => OrderStatus::OutForDelivery,
                'payment_method' => PaymentMethod::Card,
                'payment_status' => PaymentStatus::Paid,
                'delivery_fee' => 4.90,
                'items' => [
                    ['sku' => 'MED-DOLI-1000', 'quantity' => 2],
                    ['sku' => 'MED-SERP-40', 'quantity' => 1],
                ],
                'delivery' => [
                    'tracking_code' => 'TRK-MX9001AB',
                    'courier_id' => $courier->id,
                    'courier_name' => $courier->name,
                    'courier_phone' => $courier->phone,
                    'status' => DeliveryStatus::InTransit,
                    'scheduled_at' => now()->addMinutes(35),
                    'picked_up_at' => now()->subMinutes(15),
                    'latitude' => 48.8825100,
                    'longitude' => 2.3821900,
                ],
            ],
            [
                'order_number' => 'ME-20261223-B2002',
                'user_id' => null,
                'customer_name' => 'Youssef Mansouri',
                'customer_phone' => '+33 6 41 52 63 74',
                'customer_email' => 'youssef.mansouri@example.test',
                'delivery_address' => '88 Rue de Rivoli',
                'delivery_city' => 'Paris',
                'delivery_notes' => 'Déposer à l\'accueil si absent.',
                'status' => OrderStatus::Pending,
                'payment_method' => PaymentMethod::CashOnDelivery,
                'payment_status' => PaymentStatus::Pending,
                'delivery_fee' => 4.90,
                'items' => [
                    ['sku' => 'MED-AMOX-500', 'quantity' => 1],
                    ['sku' => 'MED-VITD-100K', 'quantity' => 1],
                ],
                'delivery' => null,
            ],
            [
                'order_number' => 'ME-20261222-C3003',
                'user_id' => $customer->id,
                'customer_name' => 'Sophie Delacroix',
                'customer_phone' => '+33 6 98 76 54 32',
                'customer_email' => 'sophie.delacroix@example.test',
                'delivery_address' => '19 Boulevard Voltaire',
                'delivery_city' => 'Paris',
                'delivery_notes' => null,
                'status' => OrderStatus::Delivered,
                'payment_method' => PaymentMethod::MobileMoney,
                'payment_status' => PaymentStatus::Paid,
                'delivery_fee' => 3.50,
                'items' => [
                    ['sku' => 'MED-IBUP-400', 'quantity' => 1],
                    ['sku' => 'MED-CETI-10', 'quantity' => 2],
                ],
                'delivery' => [
                    'tracking_code' => 'TRK-MX8844CD',
                    'courier_id' => $courier->id,
                    'courier_name' => $courier->name,
                    'courier_phone' => $courier->phone,
                    'status' => DeliveryStatus::Delivered,
                    'scheduled_at' => now()->subDay()->addHours(2),
                    'picked_up_at' => now()->subDay()->addHours(2)->addMinutes(10),
                    'delivered_at' => now()->subDay()->addHours(2)->addMinutes(38),
                    'recipient_name' => 'Sophie Delacroix',
                    'delivery_proof_notes' => 'Remis en main propre.',
                ],
            ],
        ];

        foreach ($ordersSeed as $seed) {
            $subtotal = 0.0;
            $requiresPrescription = false;

            foreach ($seed['items'] as $item) {
                $med = $medications[$item['sku']];
                $subtotal += (float) $med->price * $item['quantity'];
                if ($med->requires_prescription) {
                    $requiresPrescription = true;
                }
            }

            $order = Order::query()->create([
                'order_number' => $seed['order_number'],
                'user_id' => $seed['user_id'],
                'customer_name' => $seed['customer_name'],
                'customer_phone' => $seed['customer_phone'],
                'customer_email' => $seed['customer_email'],
                'delivery_address' => $seed['delivery_address'],
                'delivery_city' => $seed['delivery_city'],
                'delivery_notes' => $seed['delivery_notes'],
                'subtotal' => round($subtotal, 2),
                'delivery_fee' => $seed['delivery_fee'],
                'total_amount' => round($subtotal + $seed['delivery_fee'], 2),
                'status' => $seed['status'],
                'payment_method' => $seed['payment_method'],
                'payment_status' => $seed['payment_status'],
                'requires_prescription_verification' => $requiresPrescription,
                'ordered_at' => $seed['status'] === OrderStatus::Delivered ? now()->subDay() : now()->subMinutes(45),
            ]);

            foreach ($seed['items'] as $item) {
                $med = $medications[$item['sku']];
                $order->items()->create([
                    'medication_id' => $med->id,
                    'medication_name' => $med->name,
                    'unit_price' => $med->price,
                    'quantity' => $item['quantity'],
                    'line_total' => round((float) $med->price * $item['quantity'], 2),
                ]);
            }

            if ($seed['delivery'] !== null) {
                Delivery::query()->create(array_merge(['order_id' => $order->id], $seed['delivery']));
            }
        }

        $this->call(GabonCatalogSeeder::class);

        unset($admin, $pharmacist);
    }
}
