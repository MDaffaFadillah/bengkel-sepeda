<div class="row g-2 align-items-start rounded border p-2 mx-0 mb-2" data-detail-row>
    <div class="col-md-5">
        <label class="form-label" for="layanan-{{ $index }}" data-label="layanan">Layanan</label>
        <select required id="layanan-{{ $index }}" name="detail[{{ $index }}][layanan_id]" data-field="layanan_id"
            class="form-select @error('detail.'.$index.'.layanan_id') is-invalid @enderror">
            <option value="">Pilih layanan</option>
            @foreach ($semua_kategori as $kategori)
                @foreach ($kategori->layanan as $layanan)
                    <option value="{{ $layanan->id }}" data-kategori="{{ $kategori->id }}"
                        @selected(($baris['layanan_id'] ?? null) == $layanan->id)>{{ $layanan->kode }} · {{ $layanan->nama }}</option>
                @endforeach
            @endforeach
        </select>
        @error('detail.'.$index.'.layanan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-5 col-md-2">
        <label class="form-label" for="jumlah-{{ $index }}" data-label="jumlah">Jumlah</label>
        <input required id="jumlah-{{ $index }}" name="detail[{{ $index }}][jumlah]" data-field="jumlah" type="number" min="1" max="99" step="1"
            value="{{ is_scalar($baris['jumlah'] ?? 1) ? ($baris['jumlah'] ?? 1) : '' }}" class="form-control @error('detail.'.$index.'.jumlah') is-invalid @enderror">
        @error('detail.'.$index.'.jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-7 col-md-3">
        <label class="form-label" for="tarif-{{ $index }}" data-label="tarif">Tarif satuan (Rp)</label>
        <input required id="tarif-{{ $index }}" name="detail[{{ $index }}][tarif_satuan]" data-field="tarif_satuan" type="number" min="1" max="10000000" step="1"
            value="{{ is_scalar($baris['tarif_satuan'] ?? null) ? $baris['tarif_satuan'] : '' }}" class="form-control @error('detail.'.$index.'.tarif_satuan') is-invalid @enderror">
        @error('detail.'.$index.'.tarif_satuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2 d-md-flex justify-content-md-end mt-md-4 pt-md-2">
        <button type="button" class="btn btn-outline-danger btn-sm" data-remove-detail>Hapus baris</button>
    </div>
</div>
