document.addEventListener('DOMContentLoaded', function(){
    console.log('Javascript berhasil dijalankan');
    const cariPegawai = document.getElementById('cariPegawai');
    const tabelPegawai = document.getElementById('tabelPegawai');
    

    cariPegawai.addEventListener('input', function(){
        const kataKunci = cariPegawai.value.toLowerCase().trim();
        const barisPegawai = tabelPegawai.querySelectorAll('tbody tr:not(#pesanTidakDitemukan)');
        let jumlahDitemukan = 0;

        barisPegawai.forEach(function(baris){
            const kolom = baris.querySelectorAll('td');
            const nama = kolom[1].textContent.toLowerCase();
            const jabatan = kolom[2].textContent.toLowerCase();
            const status = kolom[3].textContent.toLowerCase();

            const isiBaris = nama + ' ' + jabatan + ' ' + status;
            if(isiBaris.includes(kataKunci)){
                baris.style.display = '';
                jumlahDitemukan++;
            }else{
                baris.style.display = 'none';
            }
        });

        if(jumlahDitemukan === 0){
            pesanTidakDitemukan.style.display = 'table-row';
        }else{
            pesanTidakDitemukan.style.display = 'none';
        }
    });
});