<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'          => 'Panadol 500mg',
                'generic_name'  => 'Paracetamol',
                'sku'           => 'MED-001',
                'barcode'       => '8964000123456',
                'description'   => 'Pain relief and fever reducer',
                'price'         => 5.00,
                'cost_price'    => 3.00,
                'stock'         => 100,
                'reorder_level' => 20,
                'unit'          => 'strip',
                'manufacturer'  => 'GSK',
                'category'      => 'Medicine',
                'expiry_date'   => now()->addMonths(18),
                'is_active'     => true,
            ],
            [
                'name'          => 'Augmentin 625mg',
                'generic_name'  => 'Amoxicillin + Clavulanic Acid',
                'sku'           => 'MED-002',
                'barcode'       => '8964000123457',
                'description'   => 'Antibiotic for bacterial infections',
                'price'         => 25.00,
                'cost_price'    => 18.00,
                'stock'         => 50,
                'reorder_level' => 15,
                'unit'          => 'strip',
                'manufacturer'  => 'GSK',
                'category'      => 'Medicine',
                'expiry_date'   => now()->addYear(),
                'is_active'     => true,
            ],
            [
                'name'          => 'Surgical Mask',
                'generic_name'  => null,
                'sku'           => 'SUP-001',
                'barcode'       => '8964000123458',
                'description'   => 'Disposable 3-ply surgical mask',
                'price'         => 2.00,
                'cost_price'    => 1.00,
                'stock'         => 500,
                'reorder_level' => 100,
                'unit'          => 'piece',
                'manufacturer'  => 'MediCare',
                'category'      => 'Supplies',
                'expiry_date'   => null,
                'is_active'     => true,
            ],
            [
                'name'          => 'Digital Thermometer',
                'generic_name'  => null,
                'sku'           => 'EQP-001',
                'barcode'       => '8964000123459',
                'description'   => 'Digital body thermometer',
                'price'         => 15.00,
                'cost_price'    => 10.00,
                'stock'         => 30,
                'reorder_level' => 10,
                'unit'          => 'piece',
                'manufacturer'  => 'Omron',
                'category'      => 'Equipment',
                'expiry_date'   => null,
                'is_active'     => true,
            ],
            [
                'name'          => 'Brufen 400mg',
                'generic_name'  => 'Ibuprofen',
                'sku'           => 'MED-003',
                'barcode'       => '8964000123460',
                'description'   => 'Anti-inflammatory and pain reliever',
                'price'         => 8.00,
                'cost_price'    => 5.00,
                'stock'         => 8, // Low stock!
                'reorder_level' => 20,
                'unit'          => 'strip',
                'manufacturer'  => 'Abbott',
                'category'      => 'Medicine',
                'expiry_date'   => now()->addMonths(6),
                'is_active'     => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
