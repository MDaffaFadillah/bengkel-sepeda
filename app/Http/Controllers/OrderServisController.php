<?php

namespace App\Http\Controllers;

use App\Enums\StatusOrderServis;
use App\Http\Requests\OrderServisRequest;
use App\Models\KategoriLayanan;
use App\Models\OrderServis;
use App\Services\OrderServisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class OrderServisController extends Controller
{
    public function __construct(private OrderServisService $service) {}

    public function index(Request $request)
    {
        $filter = $request->validate(['status' => ['nullable', Rule::enum(StatusOrderServis::class)]], [
            'status.enum' => 'Pilih status Draf atau Final.',
        ]);
        $status = $filter['status'] ?? null;
        $semua_order = OrderServis::daftar($status)->paginate(10)->withQueryString();

        return view('order-servis.index', compact('semua_order', 'status'));
    }

    public function create()
    {
        return $this->form(new OrderServis);
    }

    public function store(OrderServisRequest $request)
    {
        $orderServis = $this->service->simpan($request->validated(), $request->user());

        return redirect()->route('order-servis.show', $orderServis)->with('success', 'Draf order berhasil disimpan.');
    }

    public function show(OrderServis $orderServis)
    {
        $orderServis->load(['kategoriLayanan', 'pencatat', 'detail.layanan']);

        return view('order-servis.show', compact('orderServis'));
    }

    public function edit(OrderServis $orderServis)
    {
        Gate::authorize('update', $orderServis);

        return $this->form($orderServis->load('detail'));
    }

    public function update(OrderServisRequest $request, OrderServis $orderServis)
    {
        $orderServis = $this->service->ubah($orderServis, $request->validated(), $request->user());

        return redirect()->route('order-servis.show', $orderServis)->with('success', 'Draf order berhasil diubah.');
    }

    public function destroy(Request $request, OrderServis $orderServis)
    {
        Gate::authorize('delete', $orderServis);
        $this->service->hapus($orderServis, $request->user());

        return redirect()->route('order-servis.index')->with('success', 'Draf order berhasil dihapus.');
    }

    public function finalkan(Request $request, OrderServis $orderServis)
    {
        Gate::authorize('finalkan', $orderServis);
        $this->service->finalkan($orderServis, $request->user());

        return redirect()->route('order-servis.show', $orderServis)->with('success', 'Order berhasil difinalkan.');
    }

    private function form(OrderServis $orderServis)
    {
        $semua_kategori = KategoriLayanan::with(['layanan' => fn ($query) => $query->orderBy('kode')])
            ->orderBy('nama')->get();

        return view('order-servis.form', compact('orderServis', 'semua_kategori'));
    }
}
