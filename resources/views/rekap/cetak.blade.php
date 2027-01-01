<style>
    .rekap { width: 100%; border-collapse: collapse; font-size: 10pt; }
    .rekap th, .rekap td { border: .2mm solid #8b9a97; padding: 2mm; }
    .rekap th { background: #103f39; color: #fff; }
    .angka { text-align: right; }
    .judul { color: #103f39; }
    .footer { font-size: 9pt; color: #444; }
</style>
<page backtop="8mm" backbottom="15mm">
    <page_footer>
        <p class="footer">Dicetak {{ now()->format('d-m-Y H:i') }} · Halaman [[page_cu]] dari [[page_nb]]</p>
    </page_footer>
    <h2 class="judul">Rekap Order Servis</h2>
    <p>Bengkel Sepeda Roda Kota · Bulan servis {{ $bulan }}</p>
    @include('rekap.tabel')
</page>
