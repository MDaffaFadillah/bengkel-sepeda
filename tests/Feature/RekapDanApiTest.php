<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\OrderServis;
use Illuminate\Support\Facades\Auth;

class RekapDanApiTest extends ServisTestCase
{
    public function test_rekap_web_dan_pdf_menggunakan_periode_dan_agregat_yang_sama(): void
    {
        $this->actingAs($this->akun());
        foreach ([
            ['2026-12-02', 'RM-01', true, 125000],
            ['2026-12-13', 'RM-01', true, 75000],
            ['2026-12-18', 'RM-01', false, 300000],
            ['2026-12-20', 'RD-01', false, 50000],
            ['2027-01-01', 'RM-01', true, 500000],
        ] as [$tanggal, $kode, $final, $tarif]) {
            $layanan = Layanan::where('kode', $kode)->firstOrFail();
            $res = $this->post(route('order-servis.store'), [
                'tanggal_servis' => $tanggal, 'kode_sepeda' => 'SPD-0217', 'kategori_layanan_id' => $layanan->kategori_layanan_id,
                'detail' => [['layanan_id' => $layanan->id, 'jumlah' => 1, 'tarif_satuan' => $tarif]],
            ])->assertSessionHasNoErrors();
            if ($final) {
                $order = OrderServis::latest('id')->firstOrFail();
                $res->assertRedirect(route('order-servis.show', $order));
                $this->patch(route('order-servis.final', $order))->assertSessionHasNoErrors();
            }
        }

        $web = $this->get(route('rekap.index', ['bulan' => '2026-12']))
            ->assertOk()->assertSee('Rp200.000')->assertSee('Rp100.000,00')->assertSee('Transmisi');
        $rekap = $web->viewData('rekap')->keyBy('nama');
        $this->assertSame(1, (int) $rekap['Rem']->jumlah_draf);
        $this->assertSame(2, (int) $rekap['Rem']->jumlah_final);
        $this->assertSame(1, (int) $rekap['Roda']->jumlah_draf);
        $this->assertSame(0, (int) $rekap['Roda']->jumlah_final);
        $this->assertSame(0, (int) $rekap['Transmisi']->jumlah_draf);
        $this->assertNull($rekap['Transmisi']->rata_final);
        $pdf = $this->get(route('rekap.cetak', ['bulan' => '2026-12']))
            ->assertOk()->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="rekap-order-servis.pdf"');
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
        $htmlCetak = view('rekap.cetak', ['bulan' => '2026-12', 'rekap' => $rekap])->render();
        $this->assertStringContainsString('Rp200.000', $htmlCetak);
        $this->assertStringContainsString('Rp100.000,00', $htmlCetak);
        $this->assertStringNotContainsString('Rp500.000', $htmlCetak);
    }

    public function test_api_token_validasi_dan_logout_per_perangkat(): void
    {
        $this->get('/api/order-servis')->assertUnauthorized()->assertJsonStructure(['message']);
        $this->postJson('/api/login', $this->kredensial('salah'))->assertUnauthorized();
        $tokenA = $this->postJson('/api/login', $this->kredensial())
            ->assertOk()->assertJsonPath('user.role', 'petugas')->json('token');
        $tokenB = $this->postJson('/api/login', $this->kredensial(perangkat: 'Ponsel'))
            ->assertOk()->json('token');

        $headers = ['Authorization' => 'Bearer '.$tokenA];
        $this->getJson('/api/user', $headers)->assertOk()->assertJsonPath('phone', '081000000002');
        $data = $this->payload();
        $id = $this->postJson('/api/order-servis', $data, $headers)->assertCreated()
            ->assertJsonPath('data.total_biaya', 125000)->assertJsonPath('data.status', 'draf')
            ->assertJsonPath('data.jumlah_baris', 2)->json('data.id');
        $this->getJson('/api/order-servis?status=draf', $headers)->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta'])->assertJsonMissingPath('data.0.detail');
        $this->getJson("/api/order-servis/$id", $headers)->assertOk()
            ->assertJsonPath('data.detail.0.subtotal', 50000);
        $this->get('/api/order-servis/999999', $headers)->assertNotFound()->assertJsonStructure(['message']);
        $this->postJson('/api/order-servis', array_replace($data, ['detail' => []]), $headers)
            ->assertUnprocessable()->assertJsonValidationErrors('detail');
        $data['detail'][1]['layanan_id'] = $data['detail'][0]['layanan_id'];
        $this->postJson('/api/order-servis', $data, $headers)
            ->assertUnprocessable()->assertJsonValidationErrors('detail.1.layanan_id');

        $this->postJson('/api/logout', [], $headers)->assertOk();
        Auth::forgetGuards();
        $this->getJson('/api/user', $headers)->assertUnauthorized();
        Auth::forgetGuards();
        $this->getJson('/api/user', ['Authorization' => 'Bearer '.$tokenB])->assertOk();
    }

    private function kredensial(?string $password = null, string $perangkat = 'Laptop'): array
    {
        return ['phone' => '+62 810 0000 0002', 'password' => $password ?? $this->sandiUji(), 'perangkat' => $perangkat];
    }
}
