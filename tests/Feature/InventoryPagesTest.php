<?php

namespace Tests\Feature;

use Tests\TestCase;

class InventoryPagesTest extends TestCase
{
    public function test_dashboard_page_displays_inventory_summary_and_activity(): void
    {
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Total Barang')
            ->assertSee('Ringkasan Stok')
            ->assertSee('Aktivitas Terbaru');
    }

    public function test_product_page_displays_dummy_inventory_and_filter_controls(): void
    {
        $this->get('/barang')
            ->assertOk()
            ->assertSee('Data Barang')
            ->assertSee('Laptop Lenovo ThinkPad E14')
            ->assertSee('Semua kategori')
            ->assertSee('Tambah Barang');
    }
}
