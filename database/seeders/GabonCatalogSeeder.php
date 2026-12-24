<?php

namespace Database\Seeders;

use App\Models\Medication;
use Illuminate\Database\Seeder;

class GabonCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            ['sku' => 'GA-DOLI-500-C16', 'name' => 'Doliprane 500mg', 'generic_name' => 'Paracétamol', 'category' => 'Antalgique', 'dosage' => '500mg', 'form' => '16 comprimés', 'price' => 1130, 'description' => 'Présentation 16 comprimés.'],
            ['sku' => 'GA-DOLI-500-S12', 'name' => 'Doliprane 500mg', 'generic_name' => 'Paracétamol', 'category' => 'Antalgique', 'dosage' => '500mg', 'form' => '12 sachets', 'price' => 1025, 'description' => 'Présentation 12 sachets.'],
            ['sku' => 'GA-DOLI-300-S12', 'name' => 'Doliprane 300mg', 'generic_name' => 'Paracétamol', 'category' => 'Antalgique', 'dosage' => '300mg', 'form' => '12 sachets', 'price' => 1180, 'description' => 'Présentation 12 sachets.'],
            ['sku' => 'GA-DOLI-100-SUP10', 'name' => 'Doliprane 100mg', 'generic_name' => 'Paracétamol', 'category' => 'Antalgique', 'dosage' => '100mg', 'form' => '10 suppositoires', 'price' => 1070, 'description' => 'Présentation 10 suppositoires.'],
            ['sku' => 'GA-DOLI-300-SUP10', 'name' => 'Doliprane 300mg', 'generic_name' => 'Paracétamol', 'category' => 'Antalgique', 'dosage' => '300mg', 'form' => '10 suppositoires', 'price' => 1070, 'description' => 'Présentation 10 suppositoires.'],
            ['sku' => 'GA-EFFE-500-C16', 'name' => 'Efferalgan 500mg', 'generic_name' => 'Paracétamol', 'category' => 'Antalgique', 'dosage' => '500mg', 'form' => '16 comprimés', 'price' => 1205, 'description' => 'Présentation 16 comprimés.'],
            ['sku' => 'GA-ADVIL-200-C20', 'name' => 'Advil 200mg', 'generic_name' => 'Ibuprofène', 'category' => 'Anti-inflammatoire', 'dosage' => '200mg', 'form' => '20 comprimés', 'price' => 1265, 'description' => 'Présentation 20 comprimés.'],
            ['sku' => 'GA-NURO-200-C20', 'name' => 'Nurofen 200mg', 'generic_name' => 'Ibuprofène', 'category' => 'Anti-inflammatoire', 'dosage' => '200mg', 'form' => '20 comprimés', 'price' => 4025, 'description' => 'Présentation 20 comprimés.'],
            ['sku' => 'GA-ADVILMED-E-200', 'name' => 'Advilmed enfants', 'generic_name' => 'Ibuprofène', 'category' => 'Anti-inflammatoire', 'dosage' => '200ml', 'form' => 'Sirop', 'price' => 2550, 'description' => 'Présentation 200 ml pour enfants.'],
            ['sku' => 'GA-SPASFON-C30', 'name' => 'Spasfon', 'generic_name' => 'Phloroglucinol', 'category' => 'Gastro-entérologie', 'dosage' => null, 'form' => '30 comprimés', 'price' => 2135, 'description' => 'Présentation 30 comprimés.'],
            ['sku' => 'GA-SMECTA-S30', 'name' => 'Smecta', 'generic_name' => 'Diosmectite', 'category' => 'Gastro-entérologie', 'dosage' => null, 'form' => '30 sachets', 'price' => 3825, 'description' => 'Présentation 30 sachets.'],
            ['sku' => 'GA-IMODIUM-2-G12', 'name' => 'Imodiumcaps 2mg', 'generic_name' => 'Lopéramide', 'category' => 'Gastro-entérologie', 'dosage' => '2mg', 'form' => '12 gélules', 'price' => 4255, 'description' => 'Présentation 12 gélules.'],
            ['sku' => 'GA-MAALOX-C40', 'name' => 'Maalox', 'generic_name' => 'Aluminium/magnésium', 'category' => 'Gastro-entérologie', 'dosage' => null, 'form' => '40 comprimés', 'price' => 2620, 'description' => 'Présentation 40 comprimés.'],
            ['sku' => 'GA-GAVISCON-A-250', 'name' => 'Gaviscon adultes', 'generic_name' => 'Alginate de sodium', 'category' => 'Gastro-entérologie', 'dosage' => '250ml', 'form' => 'Suspension buvable', 'price' => 3470, 'description' => 'Présentation 250 ml.'],
            ['sku' => 'GA-GAVISCON-M-C20', 'name' => 'Gaviscon menthe', 'generic_name' => 'Alginate de sodium', 'category' => 'Gastro-entérologie', 'dosage' => null, 'form' => '20 comprimés menthe', 'price' => 1700, 'description' => 'Présentation 20 comprimés menthe.'],
            ['sku' => 'GA-GAVISCON-N-150', 'name' => 'Gaviscon nourrissons', 'generic_name' => 'Alginate de sodium', 'category' => 'Gastro-entérologie', 'dosage' => '150ml', 'form' => 'Suspension buvable', 'price' => 3000, 'description' => 'Présentation 150 ml pour nourrissons.'],
            ['sku' => 'GA-BETADINE-D-125', 'name' => 'Bétadine dermique', 'generic_name' => 'Povidone iodée', 'category' => 'Antiseptique', 'dosage' => '125ml', 'form' => 'Solution dermique', 'price' => 1620, 'description' => 'Présentation 125 ml.'],
            ['sku' => 'GA-CETAVLON-80', 'name' => 'Cetavlon', 'generic_name' => 'Cétrimide', 'category' => 'Antiseptique', 'dosage' => '80g', 'form' => 'Crème', 'price' => 1670, 'description' => 'Présentation 80 g.'],
            ['sku' => 'GA-FERVEX-A-S8', 'name' => 'Fervex adulte', 'generic_name' => 'Paracétamol/association', 'category' => 'Rhume et toux', 'dosage' => null, 'form' => '8 sachets', 'price' => 2240, 'description' => 'Présentation 8 sachets pour adultes.'],
            ['sku' => 'GA-HUMEXLIB', 'name' => 'Humexlib', 'generic_name' => null, 'category' => 'Rhume et toux', 'dosage' => null, 'form' => 'Présentation commerciale', 'price' => 1610, 'description' => 'Produit Humexlib, présentation à confirmer.'],
            ['sku' => 'GA-TOPLEXIL-150', 'name' => 'Toplexil sirop', 'generic_name' => 'Oxomemazine', 'category' => 'Rhume et toux', 'dosage' => '150ml', 'form' => 'Sirop', 'price' => 2345, 'description' => 'Présentation 150 ml.'],
            ['sku' => 'GA-LOMEXIN-2-15', 'name' => 'Lomexin 2%', 'generic_name' => 'Fenticonazole', 'category' => 'Dermatologie', 'dosage' => '2%', 'form' => '15g', 'price' => 3075, 'description' => 'Présentation 15 g.'],
        ];

        foreach ($catalog as $medication) {
            Medication::query()->updateOrCreate(
                ['sku' => $medication['sku']],
                $medication + [
                    'stock_quantity' => 25,
                    'low_stock_threshold' => 10,
                    'requires_prescription' => false,
                    'expires_at' => null,
                    'manufacturer' => null,
                    'is_active' => true,
                ],
            );
        }
    }
}
