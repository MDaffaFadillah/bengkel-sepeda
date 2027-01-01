<table class="rekap table align-middle mb-0">
    <thead class="table-light">
        <tr>
            <th scope="col" style="width: 28%">Kategori</th>
            <th scope="col" class="angka" style="width: 11%">Draf</th>
            <th scope="col" class="angka" style="width: 11%">Final</th>
            <th scope="col" class="angka" style="width: 25%">Total biaya Final</th>
            <th scope="col" class="angka" style="width: 25%">Rata-rata per Final</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rekap as $kategori)
            <tr>
                <td>{{ $kategori->nama }}</td>
                <td class="angka">{{ $kategori->jumlah_draf }}</td>
                <td class="angka">{{ $kategori->jumlah_final }}</td>
                <td class="angka">Rp{{ number_format($kategori->total_final ?? 0, 0, ',', '.') }}</td>
                <td class="angka">{{ $kategori->rata_final === null ? '—' : 'Rp'.number_format($kategori->rata_final, 2, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada kategori layanan.</td></tr>
        @endforelse
    </tbody>
</table>
