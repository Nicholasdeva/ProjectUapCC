<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'password' => 'password',
                'role' => 'admin',
            ],
        );

        User::query()->firstOrCreate(
            ['username' => 'petugas'],
            [
                'name' => 'Petugas Gudang',
                'password' => 'password',
                'role' => 'petugas',
            ],
        );

        $elektronik = Category::query()->firstOrCreate(
            ['name' => 'Elektronik'],
            ['description' => 'Perangkat elektronik dan komputer kantor'],
        );
        $atk = Category::query()->firstOrCreate(
            ['name' => 'Alat Tulis'],
            ['description' => 'Kebutuhan alat tulis dan kertas'],
        );
        $furniture = Category::query()->firstOrCreate(
            ['name' => 'Furniture'],
            ['description' => 'Meja, kursi, dan perlengkapan ruang kerja'],
        );

        $sumberTeknologi = Supplier::query()->firstOrCreate(
            ['name' => 'PT Sumber Teknologi'],
            ['phone' => '021-5550101', 'email' => 'sales@sumbertek.id', 'address' => 'Jakarta Selatan'],
        );
        $paperindo = Supplier::query()->firstOrCreate(
            ['name' => 'CV Paperindo'],
            ['phone' => '022-4209911', 'email' => 'order@paperindo.id', 'address' => 'Bandung'],
        );
        $furniturJaya = Supplier::query()->firstOrCreate(
            ['name' => 'PT Furnitur Jaya'],
            ['phone' => '031-8891234', 'email' => 'cs@furniturjaya.id', 'address' => 'Surabaya'],
        );

        $laptop = Product::query()->firstOrCreate(
            ['sku' => 'ELK-001'],
            [
                'category_id' => $elektronik->id,
                'supplier_id' => $sumberTeknologi->id,
                'name' => 'Laptop Lenovo ThinkPad E14',
                'description' => 'Laptop operasional staf',
                'unit' => 'unit',
                'stock' => 24,
                'min_stock' => 5,
                'purchase_price' => 12500000,
            ],
        );

        $kertas = Product::query()->firstOrCreate(
            ['sku' => 'ATK-014'],
            [
                'category_id' => $atk->id,
                'supplier_id' => $paperindo->id,
                'name' => 'Kertas A4 80gsm',
                'description' => 'Kertas HVS A4 untuk printer kantor',
                'unit' => 'rim',
                'stock' => 8,
                'min_stock' => 10,
                'purchase_price' => 55000,
            ],
        );

        Product::query()->firstOrCreate(
            ['sku' => 'FRN-008'],
            [
                'category_id' => $furniture->id,
                'supplier_id' => $furniturJaya->id,
                'name' => 'Kursi Kantor Ergonomis',
                'description' => 'Kursi kerja sandaran jaring',
                'unit' => 'unit',
                'stock' => 16,
                'min_stock' => 4,
                'purchase_price' => 1450000,
            ],
        );

        if (StockTransaction::query()->count() === 0) {
            StockTransaction::query()->create([
                'product_id' => $laptop->id,
                'user_id' => $admin->id,
                'supplier_id' => $sumberTeknologi->id,
                'type' => 'in',
                'quantity' => 10,
                'notes' => 'Pengadaan awal inventaris',
                'transaction_date' => now()->toDateString(),
            ]);

            StockTransaction::query()->create([
                'product_id' => $kertas->id,
                'user_id' => $admin->id,
                'supplier_id' => null,
                'type' => 'out',
                'quantity' => 4,
                'notes' => 'Pemakaian divisi administrasi',
                'transaction_date' => now()->toDateString(),
            ]);
        }
    }
}
