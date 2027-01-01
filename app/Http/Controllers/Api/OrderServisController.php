<?php

namespace App\Http\Controllers\Api;

use App\Enums\StatusOrderServis;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderServisRequest;
use App\Http\Resources\OrderServisResource;
use App\Models\OrderServis;
use App\Services\OrderServisService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderServisController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate(['status' => ['nullable', Rule::enum(StatusOrderServis::class)]], [
            'status.enum' => 'Pilih status Draf atau Final.',
        ]);

        return OrderServisResource::collection(
            OrderServis::daftar($filter['status'] ?? null)->paginate(10)->withQueryString()
        );
    }

    public function show(OrderServis $orderServis)
    {
        return new OrderServisResource($orderServis
            ->load(['kategoriLayanan', 'pencatat', 'detail.layanan'])->loadCount('detail'));
    }

    public function store(OrderServisRequest $request, OrderServisService $service)
    {
        $orderServis = $service->simpan($request->validated(), $request->user());
        $orderServis->load(['kategoriLayanan', 'pencatat', 'detail.layanan'])->loadCount('detail');

        return (new OrderServisResource($orderServis))->response()->setStatusCode(201);
    }
}
