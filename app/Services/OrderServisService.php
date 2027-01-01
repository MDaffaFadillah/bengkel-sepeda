<?php

namespace App\Services;

use App\Contracts\PembuatNomor;
use App\Enums\StatusOrderServis;
use App\Models\Layanan;
use App\Models\OrderServis;
use App\Models\User;
use Aws\Exception\AwsException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrderServisService
{
    public function __construct(private PembuatNomor $pembuatNomor) {}

    public function simpan(array $data, User $aktor): OrderServis
    {
        $foto = $this->simpanFoto($data['foto'] ?? null);

        try {
            return DB::transaction(function () use ($data, $aktor, $foto): OrderServis {
                $header = $this->header($data);
                $orderServis = OrderServis::create($header + [
                    'nomor' => $this->pembuatNomor->berikutnya(),
                    'user_id' => $aktor->id,
                    'status' => StatusOrderServis::Draf,
                    'foto' => $foto,
                ]);
                $orderServis->detail()->createMany($data['detail']);

                return $orderServis;
            }, 3);
        } catch (Throwable $exception) {
            $this->hapusFoto($foto);
            throw $exception;
        }
    }

    public function ubah(OrderServis $orderServis, array $data, User $aktor): OrderServis
    {
        $foto = $this->simpanFoto($data['foto'] ?? null);

        try {
            [$terkunci, $fotoLama] = DB::transaction(function () use ($orderServis, $data, $aktor, $foto): array {
                $terkunci = OrderServis::lockForUpdate()->findOrFail($orderServis->id);
                Gate::forUser($aktor)->authorize('update', $terkunci);
                $header = $this->header($data);
                $fotoLama = $terkunci->foto;

                if ($foto !== null) {
                    $header['foto'] = $foto;
                }

                $terkunci->update($header);
                $terkunci->detail()->delete();
                $terkunci->detail()->createMany($data['detail']);

                return [$terkunci, $fotoLama];
            }, 3);
        } catch (Throwable $exception) {
            $this->hapusFoto($foto);
            throw $exception;
        }

        if ($foto !== null) {
            $this->hapusFoto($fotoLama);
        }

        return $terkunci;
    }

    public function finalkan(OrderServis $orderServis, User $aktor): void
    {
        DB::transaction(function () use ($orderServis, $aktor): void {
            $terkunci = OrderServis::lockForUpdate()->findOrFail($orderServis->id);
            Gate::forUser($aktor)->authorize('finalkan', $terkunci);
            $terkunci->update(['status' => StatusOrderServis::Final]);
        }, 3);
    }

    public function hapus(OrderServis $orderServis, User $aktor): void
    {
        $foto = DB::transaction(function () use ($orderServis, $aktor): ?string {
            $terkunci = OrderServis::lockForUpdate()->findOrFail($orderServis->id);
            Gate::forUser($aktor)->authorize('delete', $terkunci);
            $terkunci->delete();

            return $terkunci->foto;
        }, 3);

        $this->hapusFoto($foto);
    }

    private function header(array $data): array
    {
        $detail = collect($data['detail']);
        $layanan = Layanan::whereKey($detail->pluck('layanan_id')->map(fn ($id) => (int) $id)->all())
            ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

        foreach ($detail as $index => $baris) {
            if ((int) $layanan->get((int) $baris['layanan_id'])?->kategori_layanan_id !== (int) $data['kategori_layanan_id']) {
                throw ValidationException::withMessages([
                    "detail.$index.layanan_id" => 'Layanan tidak lagi tersedia dalam kategori ini.',
                ]);
            }
        }

        return [
            'tanggal_servis' => $data['tanggal_servis'],
            'kode_sepeda' => $data['kode_sepeda'],
            'kategori_layanan_id' => $data['kategori_layanan_id'],
            'catatan' => $data['catatan'] ?? null,
            'total_biaya' => $detail->sum(fn (array $baris) => $baris['jumlah'] * $baris['tarif_satuan']),
        ];
    }

    private function simpanFoto(?UploadedFile $foto): ?string
    {
        if ($foto === null) {
            return null;
        }

        try {
            $path = $foto->store('order-servis', 'public');
        } catch (Throwable $exception) {
            Log::error('Penyimpanan foto order servis gagal.', $this->konteksKesalahanFoto($exception));
            throw ValidationException::withMessages(['foto' => 'Foto gagal disimpan. Coba unggah kembali.']);
        }

        if ($path === false) {
            Log::error('Penyimpanan foto order servis gagal.', [
                'disk' => 'public',
                'driver' => config('filesystems.disks.public.driver'),
                'detail' => 'Adapter penyimpanan mengembalikan false.',
            ]);

            throw ValidationException::withMessages(['foto' => 'Foto gagal disimpan. Coba unggah kembali.']);
        }

        return $path;
    }

    private function hapusFoto(?string $path): void
    {
        if ($path === null) {
            return;
        }

        try {
            if (! Storage::disk('public')->delete($path)) {
                Log::error('Penghapusan foto order servis gagal.', [
                    'disk' => 'public',
                    'path' => $path,
                    'detail' => 'Adapter penyimpanan mengembalikan false.',
                ]);
            }
        } catch (Throwable $exception) {
            Log::error('Penghapusan foto order servis gagal.', ['path' => $path] + $this->konteksKesalahanFoto($exception));
        }
    }

    private function konteksKesalahanFoto(Throwable $exception): array
    {
        $context = [
            'disk' => 'public',
            'driver' => config('filesystems.disks.public.driver'),
            'exception' => $exception::class,
        ];
        $detail = $exception->getMessage();

        for ($cause = $exception; $cause !== null; $cause = $cause->getPrevious()) {
            if ($cause instanceof AwsException) {
                $context['http_status'] = $cause->getStatusCode();
                $context['s3_code'] = $cause->getAwsErrorCode();
                $detail = $cause->getAwsErrorMessage() ?? $cause->getMessage();
                break;
            }
        }

        $credentials = array_filter([
            config('filesystems.disks.public.key'),
            config('filesystems.disks.public.secret'),
        ]);
        $detail = str_replace($credentials, '[redacted]', $detail);
        $detail = preg_replace('~(https?://[^\s?<>]+)\?[^\s<>]+~i', '$1?[redacted]', $detail);
        $detail = preg_replace('~(?:authorization\s*[:=]|credential=|signature=|x-amz-security-token\s*[:=])[^\r\n]*~i', '[redacted]', $detail);

        return $context + ['detail' => mb_substr($detail ?? '', 0, 500)];
    }
}
