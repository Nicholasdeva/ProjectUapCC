<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_category_crud_and_delete_protection(): void
    {
        $createResponse = $this->postJson('/kategori', [
            'name' => 'Elektronik',
            'description' => 'Perangkat elektronik kantor',
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('category.name', 'Elektronik');

        $categoryId = $createResponse->json('category.id');

        $this->getJson('/kategori')
            ->assertOk()
            ->assertJsonCount(1, 'categories');

        $this->putJson("/kategori/{$categoryId}", [
            'name' => 'Elektronik Kantor',
            'description' => 'Updated',
        ])->assertOk()
            ->assertJsonPath('category.name', 'Elektronik Kantor');

        Product::query()->create([
            'category_id' => $categoryId,
            'sku' => 'ELK-100',
            'name' => 'Monitor 24 Inch',
            'unit' => 'unit',
            'stock' => 5,
            'min_stock' => 2,
        ]);

        $this->deleteJson("/kategori/{$categoryId}")
            ->assertStatus(422);

        $emptyCategory = Category::query()->create(['name' => 'Sementara']);
        $this->deleteJson("/kategori/{$emptyCategory->id}")
            ->assertOk();

        $this->assertDatabaseMissing('categories', ['id' => $emptyCategory->id]);
    }

    public function test_supplier_crud(): void
    {
        $createResponse = $this->postJson('/supplier', [
            'name' => 'PT Mitra Niaga',
            'phone' => '08123456789',
            'email' => 'sales@mitraniaga.test',
            'address' => 'Jakarta',
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('supplier.name', 'PT Mitra Niaga');

        $supplierId = $createResponse->json('supplier.id');

        $this->getJson('/supplier')
            ->assertOk()
            ->assertJsonCount(1, 'suppliers');

        $this->putJson("/supplier/{$supplierId}", [
            'name' => 'PT Mitra Niaga Jaya',
            'phone' => '0812999888',
            'email' => 'info@mitraniaga.test',
            'address' => 'Bandung',
        ])->assertOk()
            ->assertJsonPath('supplier.name', 'PT Mitra Niaga Jaya');

        $this->deleteJson("/supplier/{$supplierId}")
            ->assertOk();

        $this->assertDatabaseMissing('suppliers', ['id' => $supplierId]);
    }

    public function test_product_crud_and_delete_protection(): void
    {
        $category = Category::query()->create(['name' => 'ATK']);
        $supplier = Supplier::query()->create(['name' => 'CV Paperindo']);
        $user = User::factory()->admin()->create();

        $createResponse = $this->postJson('/barang', [
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'sku' => 'ATK-001',
            'name' => 'Kertas A4 80gsm',
            'unit' => 'rim',
            'stock' => 10,
            'min_stock' => 3,
            'purchase_price' => 55000,
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('product.sku', 'ATK-001');

        $productId = $createResponse->json('product.id');

        $this->getJson('/barang?q=Kertas')
            ->assertOk()
            ->assertJsonCount(1, 'products');

        $this->putJson("/barang/{$productId}", [
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'sku' => 'ATK-001',
            'name' => 'Kertas A4 80gsm PaperOne',
            'unit' => 'rim',
            'stock' => 10,
            'min_stock' => 5,
            'purchase_price' => 58000,
        ])->assertOk()
            ->assertJsonPath('product.name', 'Kertas A4 80gsm PaperOne');

        $this->actingAs($user)->postJson('/transaksi-stok', [
            'product_id' => $productId,
            'supplier_id' => $supplier->id,
            'type' => 'in',
            'quantity' => 5,
            'transaction_date' => '2026-12-05',
        ])->assertCreated();

        $this->deleteJson("/barang/{$productId}")
            ->assertStatus(422);
    }

    public function test_stock_in_and_out_updates_stock_atomically_and_rejects_insufficient_stock(): void
    {
        $category = Category::query()->create(['name' => 'Elektronik']);
        $supplier = Supplier::query()->create(['name' => 'PT Sumber Teknologi']);
        $user = User::factory()->create();

        $product = Product::query()->create([
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'sku' => 'ELK-023',
            'name' => 'Tinta Printer Hitam',
            'unit' => 'pcs',
            'stock' => 5,
            'min_stock' => 2,
        ]);

        $this->actingAs($user)->postJson('/transaksi-stok', [
            'product_id' => $product->id,
            'supplier_id' => $supplier->id,
            'type' => 'in',
            'quantity' => 10,
            'notes' => 'Restok bulanan',
            'transaction_date' => '2026-12-05',
        ])->assertCreated()
            ->assertJsonPath('transaction.supplier_id', $supplier->id)
            ->assertJsonPath('transaction.type', 'in');

        $this->assertSame(15, $product->fresh()->stock);

        $this->actingAs($user)->postJson('/transaksi-stok', [
            'product_id' => $product->id,
            'supplier_id' => $supplier->id,
            'type' => 'out',
            'quantity' => 4,
            'notes' => 'Dipakai divisi keuangan',
            'transaction_date' => '2026-12-05',
        ])->assertCreated()
            ->assertJsonPath('transaction.supplier_id', null)
            ->assertJsonPath('transaction.type', 'out');

        $this->assertSame(11, $product->fresh()->stock);

        $this->actingAs($user)->postJson('/transaksi-stok', [
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => 50,
            'notes' => 'Melebihi stok',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['quantity']);

        $this->assertSame(11, $product->fresh()->stock);
        $this->assertDatabaseCount('stock_transactions', 2);
    }
}
