<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LayananController extends Controller
{
    public function index()
    {
        $semua_layanan = Layanan::with('kategoriLayanan')->orderBy('kode')->paginate(10);

        return view('layanan.index', compact('semua_layanan'));
    }

    public function create()
    {
        return $this->form(new Layanan);
    }

    public function store(Request $request)
    {
        Layanan::create($this->validasi($request, new Layanan));

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return $this->form($layanan);
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $this->validasi($request, $layanan);
        DB::transaction(function () use ($layanan, $data): void {
            $terkunci = Layanan::lockForUpdate()->findOrFail($layanan->id);
            if ($terkunci->kategori_layanan_id !== (int) $data['kategori_layanan_id'] && $terkunci->detail()->exists()) {
                throw ValidationException::withMessages([
                    'kategori_layanan_id' => 'Kategori layanan yang sudah dipakai pada order tidak dapat diubah.',
                ]);
            }

            $terkunci->update($data);
        }, 3);

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil diubah.');
    }

    public function destroy(Layanan $layanan)
    {
        try {
            $layanan->delete();
        } catch (QueryException $exception) {
            if (! in_array($exception->getCode(), ['23000', '23503'], true)) {
                throw $exception;
            }

            return back()->with('error', 'Layanan masih dipakai oleh order servis.');
        }

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }

    private function form(Layanan $layanan)
    {
        $semua_kategori = KategoriLayanan::orderBy('nama')->get();
        $semua_jenis = Layanan::JENIS;

        return view('layanan.form', compact('layanan', 'semua_kategori', 'semua_jenis'));
    }

    private function validasi(Request $request, Layanan $layanan): array
    {
        $unik = Rule::unique('layanan', 'kode');
        if ($layanan->exists) {
            $unik->ignore($layanan);
        }

        return $request->validate([
            'kategori_layanan_id' => ['required', 'integer', 'exists:kategori_layanan,id'],
            'kode' => ['required', 'string', 'max:20', $unik],
            'nama' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(array_keys(Layanan::JENIS))],
        ], [
            'kategori_layanan_id.required' => 'Pilih kategori layanan.',
            'kategori_layanan_id.integer' => 'Kategori layanan tidak valid.',
            'kategori_layanan_id.exists' => 'Kategori yang dipilih tidak tersedia.',
            'kode.required' => 'Kode layanan wajib diisi.',
            'kode.string' => 'Kode layanan harus berupa teks.',
            'kode.max' => 'Kode layanan maksimal :max karakter.',
            'kode.unique' => 'Kode layanan sudah dipakai.',
            'nama.required' => 'Nama layanan wajib diisi.',
            'nama.string' => 'Nama layanan harus berupa teks.',
            'nama.max' => 'Nama layanan maksimal :max karakter.',
            'jenis.required' => 'Pilih jenis layanan.',
            'jenis.in' => 'Jenis layanan harus Penyetelan atau Penggantian.',
        ]);
    }
}
