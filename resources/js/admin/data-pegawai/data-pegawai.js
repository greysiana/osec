
document.addEventListener('DOMContentLoaded', function () {
    const cariPegawai = document.getElementById('cariPegawai');

    // Elemen tabel
    const tabelPegawai = document.getElementById('tabelPegawai');
    const pesanTidakDitemukan = document.getElementById('pesanTidakDitemukan');

    // Elemen card
    const cardPegawai = document.querySelectorAll('.card-pegawai');
    const tidakDitemukan = document.getElementById('tidakDitemukan');

    cariPegawai.addEventListener('input', function () {
        const kataKunci = cariPegawai.value.toLowerCase().trim();

        // Pencarian pada tabel
        if (tabelPegawai) {
            const barisPegawai = tabelPegawai.querySelectorAll(
                'tbody tr:not(#pesanTidakDitemukan)'
            );

            let jumlahDitemukan = 0;
            barisPegawai.forEach(function (baris) {
                const kolom = baris.querySelectorAll('td');

                const nama = kolom[1].textContent.toLowerCase();
                const jabatan = kolom[2].textContent.toLowerCase();
                const status = kolom[3].textContent.toLowerCase();

                const isiBaris = nama + ' ' + jabatan + ' ' + status;

                if (isiBaris.includes(kataKunci)) {
                    baris.style.display = '';
                    jumlahDitemukan++;
                } else {
                    baris.style.display = 'none';
                }
            });

            if (pesanTidakDitemukan) {
                pesanTidakDitemukan.style.display =
                    jumlahDitemukan === 0 ? 'table-row' : 'none';
            }
        }

        // Pencarian pada card
        if (cardPegawai.length > 0) {
            let jumlahCardDitemukan = 0;
                cardPegawai.forEach(function (card) {
                    console.log(card.dataset);
                    const namaDariCard = String(card.dataset.nama || '').toLowerCase();
                    const jabatanDariCard = String(card.dataset.jabatan || '').toLowerCase();
                    const statusDariCard = String(card.dataset.status || '').toLowerCase();

                    const cocok =
                        namaDariCard.includes(kataKunci) ||
                        jabatanDariCard.includes(kataKunci) ||
                        statusDariCard.includes(kataKunci);

                    if (cocok) {
                        card.style.display = '';
                        jumlahCardDitemukan++;
                    } else {
                        card.style.display = 'none';
                    }

                });

            if (tidakDitemukan) {
                tidakDitemukan.style.display =
                    jumlahCardDitemukan === 0 ? 'block' : 'none';
            }
        }

    });

});
