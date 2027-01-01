'use strict';

const kategori = document.querySelector('#kategori_layanan_id');
const daftar = document.querySelector('#detail-list');
const template = document.querySelector('#template-detail');
const tambah = document.querySelector('#tambah-detail');
const labelFields = { layanan_id: 'layanan', jumlah: 'jumlah', tarif_satuan: 'tarif' };

function sinkronkanDetail() {
    const rows = [...daftar.querySelectorAll('[data-detail-row]')];

    rows.forEach((row, index) => {
        for (const field of row.querySelectorAll('[data-field]')) {
            const key = field.dataset.field;
            const label = labelFields[key];

            field.name = 'detail[' + index + '][' + key + ']';
            field.id = label + '-' + index;
            row.querySelector('[data-label="' + label + '"]').htmlFor = field.id;
        }

        const paket = row.querySelector('select');
        for (const opsi of paket.querySelectorAll('[data-kategori]')) {
            opsi.disabled = opsi.dataset.kategori !== kategori.value;
            opsi.hidden = opsi.disabled;
            if (opsi.disabled && opsi.selected) {
                paket.value = '';
            }
        }

        row.querySelector('[data-remove-detail]').disabled = rows.length === 1;
    });

    tambah.disabled = rows.length >= 20;
}

kategori.addEventListener('change', sinkronkanDetail);

tambah.addEventListener('click', () => {
    daftar.append(template.content.cloneNode(true));
    sinkronkanDetail();
    daftar.lastElementChild.querySelector('select').focus();
});

daftar.addEventListener('click', (event) => {
    const tombol = event.target.closest('[data-remove-detail]');

    if (tombol) {
        tombol.closest('[data-detail-row]').remove();
        sinkronkanDetail();
        tambah.focus();
    }
});

sinkronkanDetail();
