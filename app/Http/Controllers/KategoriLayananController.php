<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriLayananController extends Controller
{
    public function index()
    {
        $semua_kategori = KategoriLayanan::withCount('layanan')->orderBy('nama')->paginate(10);

        return view('kategori-layanan.index', compact('semua_kategori'));
    }

    public function create()
    {
        return view('kategori-layanan.form', ['kategoriLayanan' => new KategoriLayanan]);
    }

    public function store(Request $request)
    {
        KategoriLayanan::create($this->validasi($request, new KategoriLayanan));

        return redirect()->route('kategori-layanan.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriLayanan $kategoriLayanan)
    {
        return view('kategori-layanan.form', compact('kategoriLayanan'));
    }

    public function update(Request $request, KategoriLayanan $kategoriLayanan)
    {
        $kategoriLayanan->update($this->validasi($request, $kategoriLayanan));

        return redirect()->route('kategori-layanan.index')->with('success', 'Kategori berhasil diubah.');
    }

    public function destroy(KategoriLayanan $kategoriLayanan)
    {
        try {
            $kategoriLayanan->delete();
        } catch (QueryException $exception) {
            if (! in_array($exception->getCode(), ['23000', '23503'], true)) {
                throw $exception;
            }

            return back()->with('error', 'Kategori masih dipakai oleh layanan atau order servis.');
        }

        return redirect()->route('kategori-layanan.index')->with('success', 'Kategori berhasil dihapus.');
    }

    private function validasi(Request $request, KategoriLayanan $kategori): array
    {
        $unik = Rule::unique('kategori_layanan', 'nama');
        if ($kategori->exists) {
            $unik->ignore($kategori);
        }

        return $request->validate(['nama' => ['required', 'string', 'max:80', $unik]], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.string' => 'Nama kategori harus berupa teks.',
            'nama.max' => 'Nama kategori maksimal :max karakter.',
            'nama.unique' => 'Nama kategori sudah dipakai.',
        ]);
    }
}
