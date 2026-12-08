<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class KlienDashboardKpiTest extends TestCase
{
    use RefreshDatabase;

    public function test_kpi_kontrak_menampilkan_nilai_sistem_dan_progress_bar(): void
    {
        $klien = $this->klien(true);
        $produk = $this->produk();

        Contract::create([
            'user_id' => $klien->id,
            'product_id' => $produk->id,
            'contract_number' => 'CTR-KPI-001',
            'fixed_price_per_kg' => 7000,
            'committed_volume_per_cycle' => 1000,
            'status' => 'ACTIVE',
        ]);

        Invoice::create([
            'invoice_number' => 'INV-KPI-001',
            'user_id' => $klien->id,
            'period_end' => now()->toDateString(),
            'subtotal_amount' => 4000000,
            'grand_total' => 4000000,
            'due_date' => now()->addDays(30)->toDateString(),
            'status' => 'UNPAID',
        ]);

        $this->pesanan($klien, $produk, [
            'status' => 'LUNAS',
            'grand_total' => 2000000,
        ]);

        // Tiga pengiriman selesai: hanya satu yang tepat waktu sekaligus lengkap.
        $this->pesanan($klien, $produk, [
            'status' => 'SELESAI',
            'target_delivery_date' => now()->toDateString(),
            'arrival_time' => now(),
        ], 500);

        $this->pesanan($klien, $produk, [
            'status' => 'SELESAI',
            'target_delivery_date' => now()->subDay()->toDateString(),
            'arrival_time' => now(),
        ], 100);

        $this->pesanan($klien, $produk, [
            'status' => 'SELESAI_CATATAN',
            'target_delivery_date' => now()->toDateString(),
            'arrival_time' => now(),
        ], 50, 5);

        $response = $this->actingAs($klien)->get('/klien/dashboard');

        $response->assertOk();
        $this->assertEqualsWithDelta(10000000.0, $response->viewData('availableCredit'), 0.01);
        $this->assertEqualsWithDelta(14000000.0, $response->viewData('creditLimit'), 0.01);
        $this->assertEquals(1, $response->viewData('pipelineCount'));
        $this->assertEqualsWithDelta(650.0, $response->viewData('totalKgHarvest'), 0.01);
        $this->assertEqualsWithDelta(4000.0, $response->viewData('targetKg'), 0.01);
        $this->assertEquals(3, $response->viewData('otifSampleCount'));
        $this->assertEquals(2, $response->viewData('otifOnTimeCount'));
        $this->assertEquals(2, $response->viewData('otifInFullCount'));
        $this->assertEqualsWithDelta(100 / 3, $response->viewData('otifPercent'), 0.01);

        $response->assertSee('Sisa Kredit');
        $response->assertSee('Rp 10.000.000');
        $response->assertSee('Dari total kredit Rp 14.000.000');
        $response->assertSee('Persentase kredit tersisa');
        $response->assertSee('71,4%');
        $response->assertSee('Pesanan Aktif');
        $response->assertSee('Valuasi pesanan:');
        $response->assertSee('Rp 2.000.000');
        $response->assertSee('Kuota Panen Teralokasi');
        $response->assertSee('Persentase kuota teralokasi');
        $response->assertSee('16,3%');
        $response->assertSee('On-Time In-Full (OTIF)');
        $response->assertSee('33,3%');
        $response->assertSee('Dari 3 pengiriman selesai bulan ini.');
        $response->assertSee('role="progressbar"', false);

        $ordersTable = $response->viewData('ordersTable');
        $this->assertNotEmpty($ordersTable);
        foreach ($ordersTable as $orderRow) {
            $this->assertStringNotContainsString(' kg)', $orderRow['commodities']);
        }

        $response->assertSee('Komoditas Uji KPI');
        $response->assertDontSee('Komoditas Uji KPI (500 kg)');
    }

    public function test_otif_tidak_menampilkan_seratus_persentase_tanpa_data_pengiriman(): void
    {
        $klien = $this->klien(true);
        $produk = $this->produk();

        Contract::create([
            'user_id' => $klien->id,
            'product_id' => $produk->id,
            'contract_number' => 'CTR-KPI-002',
            'fixed_price_per_kg' => 7000,
            'committed_volume_per_cycle' => 1000,
            'status' => 'ACTIVE',
        ]);

        $response = $this->actingAs($klien)->get('/klien/dashboard');

        $response->assertOk();
        $this->assertNull($response->viewData('otifPercent'));
        $response->assertSee('Belum ada pengiriman selesai bulan ini.');
        $response->assertSee('—');
        $response->assertDontSee('Dari 0 pengiriman selesai bulan ini.');
    }

    public function test_klien_reguler_menampilkan_kpi_tanpa_plafon_dan_kuota_kontrak(): void
    {
        $klien = $this->klien(false);

        $response = $this->actingAs($klien)->get('/klien/dashboard');

        $response->assertOk();
        $this->assertEquals(0.0, $response->viewData('creditLimit'));
        $this->assertEquals(0.0, $response->viewData('targetKg'));
        $this->assertNull($response->viewData('otifPercent'));

        $response->assertSee('Skema Pembayaran');
        $response->assertSee('Non-Kontrak');
        $response->assertSee('Serapan Panen');
        $response->assertSee('Klien reguler — tanpa alokasi kuota panen.');
        $response->assertDontSee('Persentase kredit tersisa');
    }

    private function klien(bool $kontrak): User
    {
        return User::factory()->create([
            'role' => 'KLIEN',
            'client_type' => $kontrak ? 'B2B_KONTRAK' : 'REGULER',
            'company_name' => 'PT Uji KPI',
            'is_active' => true,
        ]);
    }

    private function produk(): Product
    {
        return Product::create([
            'sku' => 'KPI-' . Str::upper(Str::random(6)),
            'name' => 'Komoditas Uji KPI',
            'unit' => 'kg',
            'base_price' => 7000,
            'minimum_order' => 1,
        ]);
    }

    private function pesanan(
        User $klien,
        Product $produk,
        array $attributes = [],
        float $qty = 0,
        float $returnedWeight = 0
    ): Order {
        $order = Order::create(array_merge([
            'order_number' => 'ORD-KPI-' . Str::uuid(),
            'user_id' => $klien->id,
            'target_delivery_date' => now()->toDateString(),
            'delivery_address' => 'Dock Uji KPI',
            'grand_total' => 0,
            'status' => 'LUNAS',
        ], $attributes));

        if ($qty > 0) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $produk->id,
                'ordered_qty' => $qty,
                'unit_price' => 7000,
                'subtotal' => $qty * 7000,
                'returned_weight' => $returnedWeight,
            ]);
        }

        return $order;
    }
}
