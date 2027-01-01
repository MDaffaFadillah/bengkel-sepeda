<?php

namespace Tests\Feature;

use App\Contracts\PembuatNomor;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\OrderServis;
use App\Services\NomorOrderServisHarian;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class OrderServisTest extends ServisTestCase
{
    public function test_order_menghitung_total_menjaga_nomor_dan_mengunci_final(): void
    {
        $this->travelTo(Carbon::parse('2026-12-02 09:00:00', 'Asia/Jakarta'));
        $pemilik = $this->akun();
        $admin = $this->akun('081000000001');
        $this->actingAs($pemilik);
        $this->get(route('order-servis.create'))->assertOk()->assertSee('<template', false);
        $data = $this->payload();
        $this->post(route('order-servis.store'), $data + [
            'user_id' => $admin->id, 'status' => 'final', 'total_biaya' => 1, 'nomor' => 'PALS U',
        ])->assertSessionHasNoErrors();

        $order = OrderServis::firstOrFail();
        $this->assertSame('SRV-20261202-0001', $order->nomor);
        $this->assertSame('draf', $order->status->value);
        $this->assertSame($pemilik->id, $order->user_id);
        $this->assertSame(125000, $order->total_biaya);
        $this->assertCount(2, $order->detail);
        $this->get(route('order-servis.show', $order))->assertOk()->assertSee('Rp125.000');

        $data['detail'][0]['jumlah'] = 3;
        $this->put(route('order-servis.update', $order), $data)->assertSessionHasNoErrors();
        $this->assertSame(150000, $order->fresh()->total_biaya);
        $this->assertSame($order->nomor, $order->fresh()->nomor);

        $this->actingAs($this->akun('081000000003'));
        $this->get(route('order-servis.show', $order))->assertOk()->assertDontSee('Finalkan');
        $this->get(route('order-servis.edit', $order))->assertForbidden();
        $this->put(route('order-servis.update', $order), $data)->assertForbidden();
        $this->patch(route('order-servis.final', $order))->assertForbidden();
        $this->delete(route('order-servis.destroy', $order))->assertForbidden();

        $this->actingAs($admin)->patch(route('order-servis.final', $order))->assertSessionHasNoErrors();
        $this->assertSame('final', $order->fresh()->status->value);

        foreach ([$admin, $pemilik] as $user) {
            $this->actingAs($user);
            $this->get(route('order-servis.edit', $order))->assertForbidden();
            $this->put(route('order-servis.update', $order), $data)->assertForbidden();
            $this->patch(route('order-servis.final', $order))->assertForbidden();
            $this->delete(route('order-servis.destroy', $order))->assertForbidden();
        }
    }

    public function test_detail_invalid_dan_kategori_layanan_yang_sudah_dipakai(): void
    {
        $data = $this->payload();
        $this->actingAs($this->akun());
        $this->post(route('order-servis.store'), $data)->assertSessionHasNoErrors();
        $order = OrderServis::firstOrFail();

        $ganda = $data;
        $ganda['detail'][1]['layanan_id'] = $data['detail'][0]['layanan_id'];
        $redirect = $this->from(route('order-servis.edit', $order))
            ->put(route('order-servis.update', $order), $ganda)
            ->assertSessionHasErrors('detail.1.layanan_id')
            ->assertSessionHasInput('detail.1.tarif_satuan', 75000);
        $cookie = $redirect->getCookie(config('session.cookie'));
        $this->withCookie($cookie->getName(), $cookie->getValue())->get(route('order-servis.edit', $order))
            ->assertOk()
            ->assertSee('Layanan pada baris 2 sudah dipilih.')
            ->assertSee('name="detail[1][tarif_satuan]"', false)
            ->assertSee('value="75000"', false);

        $batas = $data;
        $batas['detail'][0]['jumlah'] = 100;
        $batas['detail'][1]['tarif_satuan'] = 10000001;
        $this->put(route('order-servis.update', $order), $batas)
            ->assertSessionHasErrors(['detail.0.jumlah', 'detail.1.tarif_satuan']);
        $batas['detail'] = array_fill(0, 21, $data['detail'][0]);
        $this->put(route('order-servis.update', $order), $batas)->assertSessionHasErrors('detail');

        $lain = $data;
        $lain['detail'][0]['layanan_id'] = Layanan::where('kode', 'RD-01')->value('id');
        $this->put(route('order-servis.update', $order), $lain)->assertSessionHasErrors('detail.0.layanan_id');
        $this->assertSame(125000, $order->fresh()->total_biaya);
        $this->assertDatabaseCount('order_servis_detail', 2);

        $rem = Layanan::where('kode', 'RM-01')->firstOrFail();
        $this->actingAs($this->akun('081000000001'))
            ->put(route('layanan.update', $rem), [
                'kategori_layanan_id' => KategoriLayanan::where('nama', 'Roda')->value('id'),
                'kode' => $rem->kode, 'nama' => $rem->nama, 'jenis' => $rem->jenis,
            ])->assertSessionHasErrors('kategori_layanan_id');
        $this->delete(route('layanan.destroy', $rem))->assertSessionHas('error');
    }

    public function test_foto_diganti_dan_nomor_tidak_dipakai_ulang(): void
    {
        Storage::fake('public');
        $this->travelTo(Carbon::parse('2026-12-02 09:00:00', 'Asia/Jakarta'));
        $this->actingAs($this->akun());
        $data = $this->payload();

        $this->post(route('order-servis.store'), $data + ['foto' => UploadedFile::fake()->image('sepeda.png')])
            ->assertSessionHasNoErrors();
        $order = OrderServis::firstOrFail();
        $awal = $order->foto;
        Storage::disk('public')->assertExists($awal);

        $this->put(route('order-servis.update', $order), $data)->assertSessionHasNoErrors();
        $this->assertSame($awal, $order->fresh()->foto);
        $this->put(route('order-servis.update', $order), $data + ['foto' => UploadedFile::fake()->image('baru.jpg')])
            ->assertSessionHasNoErrors();
        $baru = $order->fresh()->foto;
        Storage::disk('public')->assertExists($baru);
        Storage::disk('public')->assertMissing($awal);
        $this->get(route('order-servis.edit', $order))->assertOk()->assertSee('Foto saat ini');
        $this->get(route('order-servis.show', $order))->assertSee('/storage/'.$baru, false);

        foreach ([UploadedFile::fake()->create('dokumen.pdf'), UploadedFile::fake()->image('besar.png')->size(2049)] as $file) {
            $this->put(route('order-servis.update', $order), $data + ['foto' => $file])->assertSessionHasErrors('foto');
            $this->assertSame($baru, $order->fresh()->foto);
        }

        $this->delete(route('order-servis.destroy', $order))->assertRedirect(route('order-servis.index'));
        Storage::disk('public')->assertMissing($baru);
        $this->assertDatabaseCount('order_servis_detail', 0);
        $this->post(route('order-servis.store'), $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('order_servis', ['nomor' => 'SRV-20261202-0002']);
        $this->travelTo(Carbon::parse('2026-12-03 00:00:00', 'Asia/Jakarta'));
        $this->post(route('order-servis.store'), $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('order_servis', ['nomor' => 'SRV-20261203-0001']);

        $final = OrderServis::where('nomor', 'SRV-20261203-0001')->firstOrFail();
        $this->patch(route('order-servis.final', $final))->assertSessionHasNoErrors();
        $this->put(route('order-servis.update', $final), $data + ['foto' => UploadedFile::fake()->image('terkunci.png')])
            ->assertForbidden();
        $this->assertNull($final->fresh()->foto);
    }

    public function test_kegagalan_di_tengah_transaksi_membersihkan_file_dan_counter(): void
    {
        Storage::fake('public');
        $this->actingAs($this->akun());
        $this->app->bind(PembuatNomor::class, fn () => new class implements PembuatNomor
        {
            public function berikutnya(): string
            {
                app(NomorOrderServisHarian::class)->berikutnya();
                throw new \RuntimeException('Gagal uji sesudah alokasi nomor.');
            }
        });

        $this->post(route('order-servis.store'), $this->payload() + ['foto' => UploadedFile::fake()->image('sepeda.png')])
            ->assertServerError();
        $this->assertDatabaseCount('order_servis', 0);
        $this->assertDatabaseCount('order_servis_detail', 0);
        $this->assertDatabaseCount('counter_order_servis', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
