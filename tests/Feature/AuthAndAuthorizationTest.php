<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/barang')->assertRedirect('/login');
        $this->get('/kategori')->assertRedirect('/login');
        $this->get('/supplier')->assertRedirect('/login');
        $this->get('/transaksi-stok')->assertRedirect('/login');
    }

    public function test_user_can_login_with_username_and_password_and_logout(): void
    {
        $user = User::factory()->create([
            'username' => 'fahmi_petugas',
            'password' => 'secret123',
            'role' => 'petugas',
        ]);

        $this->get('/login')->assertOk()->assertSee('InventarisKu');

        $this->post('/login', [
            'username' => 'fahmi_petugas',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();

        $this->post('/login', [
            'username' => 'fahmi_petugas',
            'password' => 'secret123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_user_can_register_as_petugas(): void
    {
        $this->get('/register')->assertOk()->assertSee('Buat Akun Baru');

        $this->post('/register', [
            'name' => 'Fahmi Integration',
            'username' => 'fahmi_new',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'fahmi_new',
            'role' => 'petugas',
        ]);
    }

    public function test_petugas_role_restrictions_and_admin_access(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);
        $admin = User::factory()->admin()->create();
        $category = Category::query()->create(['name' => 'ATK']);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'sku' => 'ATK-101',
            'name' => 'Pulpen Hitam',
            'unit' => 'pcs',
            'stock' => 20,
            'min_stock' => 5,
        ]);

        $this->actingAs($petugas);
        $this->get('/dashboard')->assertOk();
        $this->get('/barang')->assertOk();
        $this->get('/transaksi-stok')->assertOk();
        $this->get('/kategori')->assertForbidden();
        $this->get('/supplier')->assertForbidden();
        $this->post('/barang', ['name' => 'Test'])->assertForbidden();

        $this->post('/transaksi-stok', [
            'product_id' => $product->id,
            'type' => 'out',
            'quantity' => 3,
            'transaction_date' => '2026-12-10',
        ])->assertRedirect();

        $this->assertSame(17, $product->fresh()->stock);

        $this->actingAs($admin);
        $this->get('/kategori')->assertOk();
        $this->get('/supplier')->assertOk();
    }
}
