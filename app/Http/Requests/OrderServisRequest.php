<?php

namespace App\Http\Requests;

use App\Models\OrderServis;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderServisRequest extends FormRequest
{
    public function authorize(): bool
    {
        $orderServis = $this->route('orderServis');

        return ! $orderServis instanceof OrderServis || $this->user()->can('update', $orderServis);
    }

    public function rules(): array
    {
        $kategori = $this->input('kategori_layanan_id');

        return [
            'tanggal_servis' => ['required', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'kode_sepeda' => ['required', 'string', 'max:24'],
            'kategori_layanan_id' => ['required', 'integer', 'exists:kategori_layanan,id'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'detail' => ['required', 'array', 'list', 'min:1', 'max:20'],
            'detail.*' => ['required', 'array:layanan_id,jumlah,tarif_satuan'],
            'detail.*.layanan_id' => [
                'required', 'integer', 'distinct',
                Rule::exists('layanan', 'id')->where('kategori_layanan_id', is_scalar($kategori) ? $kategori : null),
            ],
            'detail.*.jumlah' => ['required', 'integer', 'between:1,99'],
            'detail.*.tarif_satuan' => ['required', 'integer', 'between:1,10000000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'tanggal_servis.date_format' => 'Tanggal servis harus berformat YYYY-MM-DD.',
            'tanggal_servis.after_or_equal' => 'Tanggal servis paling awal adalah 1000-01-01.',
            'kategori_layanan_id.integer' => 'Kategori layanan tidak valid.',
            'kategori_layanan_id.exists' => 'Kategori layanan tidak ditemukan.',
            'detail.required' => 'Tambahkan minimal satu detail layanan.',
            'detail.array' => 'Detail harus berupa daftar layanan.',
            'detail.list' => 'Detail harus berupa daftar berurutan.',
            'detail.min' => 'Tambahkan minimal satu detail layanan.',
            'detail.max' => 'Satu order dapat memuat maksimal :max layanan.',
            'detail.*.array' => 'Format detail baris :position tidak valid.',
            'detail.*.layanan_id.required' => 'Pilih layanan pada baris :position.',
            'detail.*.layanan_id.integer' => 'Layanan pada baris :position tidak valid.',
            'detail.*.layanan_id.distinct' => 'Layanan pada baris :position sudah dipilih.',
            'detail.*.layanan_id.exists' => 'Layanan pada baris :position tidak tersedia dalam kategori ini.',
            'detail.*.jumlah.required' => 'Jumlah pada baris :position wajib diisi.',
            'detail.*.jumlah.integer' => 'Jumlah pada baris :position harus berupa bilangan bulat.',
            'detail.*.jumlah.between' => 'Jumlah pada baris :position harus antara 1 dan 99.',
            'detail.*.tarif_satuan.required' => 'Tarif pada baris :position wajib diisi.',
            'detail.*.tarif_satuan.integer' => 'Tarif pada baris :position harus berupa rupiah bulat.',
            'detail.*.tarif_satuan.between' => 'Tarif pada baris :position harus antara Rp1 dan Rp10.000.000.',
            'foto.image' => 'Foto harus berupa gambar JPG, JPEG, atau PNG.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'foto.extensions' => 'Ekstensi foto harus JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MiB.',
            'foto.uploaded' => 'Foto gagal diunggah. Ukuran foto maksimal 2 MiB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'tanggal_servis' => 'Tanggal servis', 'kode_sepeda' => 'Kode sepeda',
            'kategori_layanan_id' => 'Kategori layanan', 'catatan' => 'Catatan',
        ];
    }
}
