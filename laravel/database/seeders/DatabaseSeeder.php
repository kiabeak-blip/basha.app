<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\QualityGrade;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $branch = Branch::create([
            'name' => 'Bole Branch',
            'address' => 'Bole Road, Addis Ababa',
            'phone' => '0911000000',
            'is_active' => true,
        ]);

        // Staff log in with branch + PIN, not email/password — password is a
        // required column but unused for this flow.
        foreach ([
            ['name' => 'Selam (Server)', 'email' => 'server@basha.test', 'role' => 'server', 'pin_code' => '1111'],
            ['name' => 'Dawit (Kitchen)', 'email' => 'kitchen@basha.test', 'role' => 'kitchen', 'pin_code' => '2222'],
            ['name' => 'Marta (Cashier)', 'email' => 'cashier@basha.test', 'role' => 'cashier', 'pin_code' => '3333'],
            ['name' => 'Yonas (Admin)', 'email' => 'admin@basha.test', 'role' => 'admin', 'pin_code' => '9999'],
        ] as $staff) {
            User::create([
                ...$staff,
                'branch_id' => $branch->id,
                'password' => Hash::make('password'),
            ]);
        }

        foreach (['Table 1', 'Table 2', 'Table 3', 'Table 4', 'Patio 1'] as $name) {
            DiningTable::create(['branch_id' => $branch->id, 'name' => $name, 'is_active' => true]);
        }

        $beef = Category::create(['name' => 'Beef', 'slug' => 'beef']);
        $lamb = Category::create(['name' => 'Lamb', 'slug' => 'lamb']);
        $menu = Category::create(['name' => 'Menu', 'slug' => 'menu']);

        $premium = QualityGrade::create(['name' => 'Premium', 'sort_order' => 1]);
        $regular = QualityGrade::create(['name' => 'Regular', 'sort_order' => 2]);
        $economy = QualityGrade::create(['name' => 'Economy', 'sort_order' => 3]);

        $beefCut = Product::create([
            'category_id' => $beef->id,
            'name' => 'Beef Tibs Cut',
            'type' => 'raw',
            'unit_type' => 'kg',
            'min_order_qty' => 0.5,
            'qty_increment' => 0.25,
            'is_active' => true,
        ]);
        ProductPrice::create(['product_id' => $beefCut->id, 'quality_grade_id' => $premium->id, 'price' => 450]);
        ProductPrice::create(['product_id' => $beefCut->id, 'quality_grade_id' => $regular->id, 'price' => 380]);
        ProductPrice::create(['product_id' => $beefCut->id, 'quality_grade_id' => $economy->id, 'price' => 320]);

        $lambChops = Product::create([
            'category_id' => $lamb->id,
            'name' => 'Lamb Chops',
            'type' => 'raw',
            'unit_type' => 'kg',
            'min_order_qty' => 0.5,
            'qty_increment' => 0.25,
            'is_active' => true,
        ]);
        ProductPrice::create(['product_id' => $lambChops->id, 'quality_grade_id' => $premium->id, 'price' => 500]);
        ProductPrice::create(['product_id' => $lambChops->id, 'quality_grade_id' => $regular->id, 'price' => 420]);

        $grilledTibs = Product::create([
            'category_id' => $beef->id,
            'name' => 'Grilled Beef Tibs',
            'type' => 'prepared',
            'unit_type' => 'plate',
            'min_order_qty' => 1,
            'qty_increment' => 1,
            'prep_styles' => ['Grill', 'Stew', 'Kurt'],
            'service_fee' => 50,
            'is_active' => true,
        ]);
        ProductPrice::create(['product_id' => $grilledTibs->id, 'quality_grade_id' => null, 'price' => 400]);

        $shiro = Product::create([
            'category_id' => $menu->id,
            'name' => 'Shiro',
            'type' => 'menu',
            'unit_type' => 'plate',
            'min_order_qty' => 1,
            'qty_increment' => 1,
            'is_active' => true,
        ]);
        ProductPrice::create(['product_id' => $shiro->id, 'quality_grade_id' => null, 'price' => 150]);
    }
}
