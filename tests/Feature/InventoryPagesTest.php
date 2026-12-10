<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_dashboard_page_displays_inventory_summary_and_activity(): void
    {
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Total Barang')
            ->assertSee('Ringkasan Stok')
            ->assertSee('Aktivitas Terbaru');
    }

    public function test_product_page_displays_inventory_and_filter_controls(): void
    {
        $category = Category::query()->create(['name' => 'Elektronik']);
        $supplier = Supplier::query()->create(['name' => 'PT Sumber Teknologi']);

        Product::query()->create([
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'sku' => 'ELK-001',
            'name' => 'Laptop Lenovo ThinkPad E14',
            'unit' => 'unit',
            'stock' => 24,
            'min_stock' => 5,
        ]);

        $this->get('/barang')
            ->assertOk()
            ->assertSee('Data Barang')
            ->assertSee('Laptop Lenovo ThinkPad E14')
            ->assertSee('Semua kategori')
            ->assertSee('Tambah Barang');
    }

    public function test_category_supplier_and_stock_transaction_pages_render_properly(): void
    {
        $this->get('/kategori')
            ->assertOk()
            ->assertSee('Kategori Barang')
            ->assertSee('Tambah Kategori');

        $this->get('/supplier')
            ->assertOk()
            ->assertSee('Data Supplier')
            ->assertSee('Tambah Supplier');

        $this->get('/transaksi-stok')
            ->assertOk()
            ->assertSee('Transaksi Stok')
            ->assertSee('Catat Stok Masuk')
            ->assertSee('Catat Stok Keluar');
    }
}
