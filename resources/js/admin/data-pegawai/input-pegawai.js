const foto = document.getElementById('foto');
const gambarPreview = document.getElementById('gambarPreview');
foto.addEventListener('change', function(){
    const file = this.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(event){
            gambarPreview.src = event.target.result;
            gambarPreview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }else{
        gambarPreview.src = '';
        gambarPreview.style.display = 'none';
    }
});


const btnBatal = document.getElementById('btnBatal');
const form = document.querySelector('form');
const namaFileTerpilih = document.getElementById('namaFileTerpilih');
const fotoTemp = document.getElementById('fotoTemp');
const fotoTempName = document.getElementById('fotoTempName');
btnBatal.addEventListener('click', function(){
    form.reset();
    form.querySelectorAll('input').forEach(function(input){
        if(input.type !== 'button' && input.type !== 'submit'){
            if(input.type === 'radio' || input.type === 'checkbox'){
                input.checked = false;
            }else{
                input.value = '';
            }
        }
    });
    form.querySelectorAll('select').forEach(function(select){
        select.selectedIndex = 0;
    });


    foto.value = '';
    gambarPreview.src = '';
    gambarPreview.style.display = 'none';
    namaFileTerpilih.textContent = 'No file chosen';
    fotoTemp.value = '';
    fotoTempName.value = '';

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
});


document.addEventListener('DOMContentLoaded', function(){
    const teksJabatan = document.getElementById('teksJabatan');
    const teksStatusKepegawaian = document.getElementById('teksStatusKepegawaian');
    const teksStatus = document.getElementById('teksStatus');
    function ubahTeksJabatan(){
        if(window.innerWidth >= 770 && window.innerWidth <= 928){
            teksJabatan.textContent = teksJabatan.dataset.mobile;
            teksStatusKepegawaian.textContent = teksStatusKepegawaian.dataset.mobile;
            teksStatus.textContent = teksStatus.dataset.mobile;
        }else{
            teksJabatan.textContent = teksJabatan.dataset.desktop;
            teksStatusKepegawaian.textContent = teksStatusKepegawaian.dataset.desktop;
            teksStatus.textContent = teksStatus.dataset.desktop;
        }
    }
    ubahTeksJabatan();
    window.addEventListener('resize', ubahTeksJabatan);
});


document.addEventListener('DOMContentLoaded', function(){
    const inputTempat = document.getElementById('tempat_lahir');
    const hasilTempat = document.getElementById('hasilTempatLahir');
    const errorTempat = document.getElementById('errorTempatLahir');
    const form = document.querySelector('form');
    const tempatDipilihInput = document.getElementById('tempat_lahir_dipilih');
    let daftarKota = [];

    fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
    .then(response=>response.json())
    .then(async provinsi => {
        for(const item of provinsi){
            const response = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${item.id}.json`);
            const kota = await response.json();
            kota.forEach(function(data){
                daftarKota.push(data.name);
            });
        }
    })
    .catch(error => {console.error('Gagal mengambil data:', error); });
    inputTempat.addEventListener('input', function(){
        const keyword = this.value.toLowerCase();
        tempatDipilihInput.value = '';
        hasilTempat.innerHTML = '';
        if(keyword === ''){
            return;
        }
        const hasil = daftarKota.filter(function(kota){
            return kota.toLowerCase().includes(keyword);
        });
        hasil.forEach(function(kota){
            const option = document.createElement('div');
            option.textContent = kota;
            option.classList.add('item-search');
            option.addEventListener('click',function(){
                inputTempat.value = kota;
                tempatDipilihInput.value = kota;
                hasilTempat.innerHTML = '';
                errorTempat.textContent = '';
                inputTempat.classList.remove('input-error');
            });
            hasilTempat.appendChild(option);
        });
    });
    form.addEventListener('submit', function(event){
        if(inputTempat.value.trim() === '' || inputTempat.value.trim() !== tempatDipilihInput.value.trim()){
            event.preventDefault();
            errorTempat.textContent = 'Tempat lahir harus dipilih dari daftar yang tersedia.';
            inputTempat.classList.add('input-error');
            inputTempat.focus();
        }
    });
});


const hidePassword = document.getElementById('hidePassword');
const showPassword = document.getElementById('showPassword');
const password = document.querySelector('#password');
showPassword.addEventListener('click', function(){
    hidePassword.style.display = 'block';
    showPassword.style.display = 'none';
    password.type = 'text';
});
hidePassword.addEventListener('click', function(){
    hidePassword.style.display = 'none';
    showPassword.style.display = 'block';
    password.type = 'password';
});


const hidePasswordConfirm = document.getElementById('hidePasswordConfirm');
const showPasswordConfirm = document.getElementById('showPasswordConfirm');
const passwordConfirm = document.querySelector('#password_confirmation');
showPasswordConfirm.addEventListener('click', function(){
    showPasswordConfirm.style.display = 'none';
    hidePasswordConfirm.style.display = 'block';
    passwordConfirm.type = 'text';
});
hidePasswordConfirm.addEventListener('click', function(){
    hidePasswordConfirm.style.display = 'none';
    showPasswordConfirm.style.display = 'block';
    passwordConfirm.type = 'password';
});


document.addEventListener('DOMContentLoaded', function(){
    const provinsi = document.getElementById('provinsi');
    const hasilProvinsi = document.getElementById('hasilProvinsi');
    const idProvinsi = document.getElementById('idProvinsi');
    const errorProvinsi = document.getElementById('errorProvinsi');

    const kotaKabupaten = document.getElementById('kotaKabupaten');
    const hasilKota = document.getElementById('hasilKota');
    const idKabupaten = document.getElementById('idKabupaten');
    const errorKota = document.getElementById('errorKota');

    const kecamatan = document.getElementById('kecamatan');
    const hasilKecamatan = document.getElementById('hasilKecamatan');
    const idKecamatan = document.getElementById('idKecamatan');
    const errorKecamatan = document.getElementById('errorKecamatan');

    const kelurahan = document.getElementById('kelurahan');
    const hasilKelurahan = document.getElementById('hasilKelurahan');
    const idKelurahan = document.getElementById('idKelurahan');
    const errorKelurahan = document.getElementById('errorKelurahan');

    let dataProvinsi = [];
    let daftarKota = [];
    let daftarKecamatan = [];
    let daftarKelurahan = [];
    fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
    .then(function(response){
        return response.json();
    })
    .then(function(data){
        dataProvinsi = data;
        console.log('Data provinsi berhasil diambil:', data);
    })
    .catch(function(error){
        console.error('Terjadi kesalahan:', error);
    });

    provinsi.addEventListener('input', function(){
        const keyword = this.value.toLowerCase().trim();

        hasilProvinsi.innerHTML = '';
        idProvinsi.value = '';

        kotaKabupaten.value = '';
        idKabupaten.value = '';
        kotaKabupaten.disabled = true;
        daftarKota = [];
        hasilKota.innerHTML = '';

        kecamatan.value = '';
        idKecamatan.value = '';
        kecamatan.disabled = true;
        daftarKecamatan = [];
        hasilKecamatan.innerHTML = '';

        kelurahan.value = '';
        idKelurahan.value = '';
        kelurahan.disabled = true;
        daftarKelurahan = [];
        hasilKelurahan.innerHTML = '';

        if(keyword === ''){
            return;
        }

        const hasil = dataProvinsi.filter(function(item){
            return item.name.toLowerCase().includes(keyword);
        });

        hasil.forEach(function(item){
            const pilihan = document.createElement('div');
            pilihan.textContent = item.name;
            pilihan.addEventListener('click', function(){
                provinsi.value = item.name;
                idProvinsi.value = item.id;
                hasilProvinsi.innerHTML = '';
                //Mengambil kota berdasarkan provinsi
                ambilKota(item.id);
                errorProvinsi.textContent = '';
            });
            hasilProvinsi.appendChild(pilihan);
        });
    });

    function ambilKota(idProvinsi){
        fetch('https://www.emsifa.com/api-wilayah-indonesia/api/regencies/' + idProvinsi + '.json')
        .then(function(response){
            return response.json();
        })
        .then(function(data){
            daftarKota = data;
            kotaKabupaten.disabled = false;
            kotaKabupaten.placeholder = 'Masukan nama kota/kabupaten';
            console.log('Data kota berhasil diambil:', data);
        })
        .catch(function(error){
            console.error('Gagal mengambil data kota:', error);
        });
    }

    kotaKabupaten.addEventListener('input', function(){
        const keyword = this.value.toLowerCase().trim();
        hasilKota.innerHTML = '';
        idKabupaten.value = '';

        kecamatan.value = '';
        idKecamatan.value = '';
        kecamatan.disabled = true;
        daftarKecamatan = [];
        kecamatan.innerHTML = '';

        kelurahan.value = '';
        idKelurahan.value = '';
        kelurahan.disabled = true;
        kelurahan.placeholder = "Pilih kecamatan terlebih dahulu";
        daftarKelurahan = [];
        kelurahan.innerHTML = '';

        if(keyword === ''){
            return;
        }
        const hasil = daftarKota.filter(function(item){
            return item.name.toLowerCase().includes(keyword);
        });

        hasil.forEach(function(item){
            const pilihan = document.createElement('div');
            pilihan.textContent = item.name;
            pilihan.addEventListener('click', function(){
                kotaKabupaten.value = item.name;
                hasilKota.innerHTML = '';
                idKabupaten.value = item.id;
                errorKota.textContent = '';
                console.log('ID Kabupaten : ', item.id);
                ambilKecamatan(item.id);
            });
            hasilKota.appendChild(pilihan);
        });
    });

    function ambilKecamatan(idKabupaten){
        fetch('https://www.emsifa.com/api-wilayah-indonesia/api/districts/' + idKabupaten + '.json')
        .then(function(response){
            return response.json();
        })
        .then(function(data){
            console.log('Seluruh responss : ', data);
            console.log('Daftar kecamatan : ', data.data);
            daftarKecamatan = data;
            console.log('Apakah berbentuk Array : ', Array.isArray(daftarKecamatan));
            kecamatan.disabled = false;
            kecamatan.placeholder = "Masukan nama kecamatan.";
        })
        .catch(function(error){
            console.log('Data kecamatan gagal diambil : ', error);
        });
    }

    kecamatan.addEventListener('input', function(){
        const keyword = this.value.toLowerCase().trim();
        hasilKecamatan.innerHTML = '';
        idKecamatan.value = '';

        kelurahan.value = '';
        idKelurahan.value = '';
        kelurahan.disabled = true;
        daftarKelurahan = [];
        kelurahan.innerHTML = '';

        if(keyword === ''){
            return;
        }

        const hasil = daftarKecamatan.filter(function(item){
            return item.name.toLowerCase().includes(keyword);
        });

        hasil.forEach(function(item){
            const pilihan = document.createElement('div');
            pilihan.textContent = item.name;
            pilihan.addEventListener('click', function(){
                kecamatan.value = item.name;
                hasilKecamatan.innerHTML = '';
                idKecamatan.value = item.id;
                errorKecamatan.textContent = '';
                ambilKelurahan(item.id);
            });
            hasilKecamatan.appendChild(pilihan);
        });
    });


    function ambilKelurahan(idKecamatan){
        fetch('https://www.emsifa.com/api-wilayah-indonesia/api/villages/' + idKecamatan + '.json')
        .then(function(response){
            console.log('Status response: ', response.status);
            return response.json();
        })
        .then(function(data){
            console.log('Data kelurahan: ', data);
            daftarKelurahan = data;
            kelurahan.disabled = false;
            console.log('Status disabled: ', kelurahan.disabled);
            kelurahan.placeholder = "Masukan nama kelurahan.";
        })
        .catch(function(error){
            console.log('Data kelurahan yang diambil gagal : ', error);
        });
    }

    kelurahan.addEventListener('input', function(){
        const keyword = this.value.toLowerCase().trim();
        hasilKelurahan.innerHTML = '';
        idKelurahan.value = '';

        if(keyword === ''){
            return;
        }

        const hasil = daftarKelurahan.filter(function(item){
            return item.name.toLowerCase().includes(keyword);
        });

        hasil.forEach(function(item){
            const pilihan = document.createElement('div');
            pilihan.textContent = item.name;
            pilihan.addEventListener('click', function(){
                kelurahan.value = item.name;
                hasilKelurahan.innerHTML = '';
                idKelurahan.value = item.id;
                errorKelurahan.textContent = '';
            });
            hasilKelurahan.appendChild(pilihan);
        });
    });

    //Validasi form provinsi sebelum form dikirim
    const form = provinsi.closest('form');
    form.addEventListener('submit', function(event){
        let valid = true;
        if(idProvinsi.value === ''){
            event.preventDefault();
            errorProvinsi.textContent = 'Silahkan pilih provinsi dari daftar yang tersedia';
            valid = false;
        }else{
            errorProvinsi.textContent = '';
        }

        if(idKabupaten.value === ''){
            errorKota.textContent = 'Silahkan pilih kota / kabupaten dari yang tersedia';
            if(valid){
                kotaKabupaten.focus();
            }
            valid = false;
        }else{
            errorKota.textContent = '';
        }

        if(idKecamatan.value === ''){
            errorKecamatan.textContent = 'Silahkan pilih kecamatan dari yang tersedia.';
            if(valid){
                kecamatan.focus();
            }
            valid = false;
        }else{
            errorKecamatan.textContent = '';
        }

        if(idKelurahan.value === ''){
            errorKelurahan.textContent = 'Silahkan pilih kelurahan dari yang tersedia.';
            if(valid){
                kelurahan.focus();
            }
        }else{
            errorKelurahan.textContent = '';
        }

        // Jika tidak valid
        if(!valid){
            event.preventDefault();
            if(idProvinsi.value === ''){
                provinsi.focus();
            }else if(idKabupaten.value === ''){
                kotaKabupaten.focus();
            }else if(idKecamatan.value === ''){
                kecamatan.focus();
            }else if(idKelurahan.value === ''){
                kelurahan.focus();
            }
        }
    });
});


document.addEventListener('DOMContentLoaded', function(){
    const combobox = document.getElementById('comboboxStatus');
    const toggleStatus = document.getElementById('toggleStatus');
    const teksStatus = document.getElementById('teksStatus');
    const pilihanStatus = document.getElementById('pilihanStatus');
    const inputStatus = document.getElementById('status');

    toggleStatus.addEventListener('click', function(){
        combobox.classList.toggle('active');
    });

    const daftarPilihan = pilihanStatus.querySelectorAll('.combobox-option');

    daftarPilihan.forEach(function(pilihan){
        pilihan.addEventListener('click', function(){
            const value = this.dataset.value;
            const label = this.textContent.trim();
            inputStatus.value = value;
            teksStatus.textContent = label;
            combobox.classList.remove('active');
        });
    });

    document.addEventListener('click', function(event){
        if(!combobox.contains(event.target)){
            combobox.classList.remove('active');
        }
    });
});


document.addEventListener('DOMContentLoaded', function(){
    const comboboxStatusKepegawaian = document.getElementById('comboboxStatusKepegawaian');
    const toggleStatusKepegawaian = document.getElementById('toggleStatusKepegawaian');
    const teksStatusKepegawaian = document.getElementById('teksStatusKepegawaian');
    const pilihanStatusKepegawaian = document.getElementById('pilihanStatusKepegawaian');
    const inputStatusKepegawaian = document.getElementById('statusKepegawaian');

    toggleStatusKepegawaian.addEventListener('click', function(){
        comboboxStatusKepegawaian.classList.toggle('active');
    });

    const daftarPilihanKepegawaian = pilihanStatusKepegawaian.querySelectorAll('.comboboxKepegawaian-option');

    daftarPilihanKepegawaian.forEach(function(pilihan){
        pilihan.addEventListener('click', function(){
            const value = this.dataset.value;
            const label = this.textContent.trim();
            inputStatusKepegawaian.value = value;
            teksStatusKepegawaian.textContent = label;
            comboboxStatusKepegawaian.classList.remove('active');
        });
    });

    document.addEventListener('click', function(event){
        if(!comboboxStatusKepegawaian.contains(event.target)){
            comboboxStatusKepegawaian.classList.remove('active');
        }
    });
});


document.addEventListener('DOMContentLoaded', function(){
    const comboboxJabatan = document.getElementById('comboboxJabatan');
    const toggleJabatan = document.getElementById('toggleJabatan');
    const teksJabatan = document.getElementById('teksJabatan');
    const pilihanJabatan = document.getElementById('pilihanJabatan');
    const inputJabatan = document.getElementById('idJabatan');
    toggleJabatan.addEventListener('click', function(){
        comboboxJabatan.classList.toggle('active');
    });
    const daftarPilihan = pilihanJabatan.querySelectorAll('.comboboxJabatan-option');
    daftarPilihan.forEach(function(pilihan){
        pilihan.addEventListener('click', function(){
            const value = this.dataset.value;
            const label = this.textContent.trim();
            inputJabatan.value = value;
            teksJabatan.textContent = label;
            comboboxJabatan.classList.remove('active');
        });
    });
    document.addEventListener('click', function(event){
        if(!comboboxJabatan.contains(event.target)){
            comboboxJabatan.classList.remove('active');
        }
    });
});

document.addEventListener('DOMContentLoaded', function(){
    const daftarTanggal = [
        'tanggal_masuk',
        'tanggal_lahir'
    ];

    daftarTanggal.forEach(function(id){
        const inputTanggal = document.getElementById(id);
        if(inputTanggal){
            flatpickr(inputTanggal, {
                locale: "id",
                dateFormat: "Y-m-d",
                altInput: true,
                altFormat: "d/m/Y",
                disableMobile: true,
                position: "auto",
                static: false,
                appendTo: document.body,
                allowInput: true,

                onReady: function(selectedDates, dateStr, instance){
                    // Simpan ID input asli
                    const idAsli = instance.input.id;
                    // Berikan ID asli kepada input yang terlihat
                    instance.altInput.id = idAsli;
                    // Berikan ID baru kepada input tersembunyi
                    instance.input.id = idAsli + '_value';
                }
            });
        }
    });
});

document.addEventListener('DOMContentLoaded', function(){
    const foto = document.getElementById('foto');
    const gambarPreview = document.getElementById('gambarPreview');
    const urlUpload = document.querySelector('meta[name="pegawai-upload-url"]').content;
    const fotoTemp = document.getElementById('fotoTemp');
    const fotoTempName = document.getElementById('fotoTempName');
    const namaFileTerpilih = document.getElementById('namaFileTerpilih');

    foto.addEventListener('change', function(){
        const file = this.files[0];
        if(!file){
            return;
        }

        // Validasi jenis file
        const tipeDiizinkan = ['image/jpeg', 'image/png'];

        if(!tipeDiizinkan.includes(file.type)){
            alert('Foto harus berformat JPG, JPEG, atau PNG.');
            foto.value = '';
            return;
        }

        // Validasi ukuran maksimal 2 MB
        if(file.size > 2 * 1024 * 1024){
            alert('Ukuran foto maksimal 2 MB.');
            foto.value = '';
            return;
        }

        // Menyiapkan data foto
        const formData = new FormData();
        formData.append('foto', file);

        // Mengirim foto ke Laravel
        fetch(urlUpload, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                'Accept': 'application/json'
            },
            body: formData
        })

        .then(function(response){
            if(!response.ok){
                throw new Error('Gagal mengunggah foto.');
            }
            return response.json();
        })
        
        .then(function(data) {
            if (data.success) {
                fotoTemp.value = data.path;
                fotoTempName.value = data.name;
                gambarPreview.src = data.url;
                gambarPreview.style.display = 'block';
                namaFileTerpilih.textContent = data.name;
                console.log('Foto berhasil diunggah:', data);
            }
        })

        .catch(function(error) {
            console.error('Upload foto gagal:', error);
            alert(error.message);
        });
    });
});

const kodePos = document.getElementById('kode_pos');
kodePos.addEventListener('input', function(){
    this.value = this.value.replace(/[^0-9]/g, '');
});

const no_hp = document.getElementById('no_hp');
no_hp.addEventListener('input', function(){
    this.value = this.value.replace(/[^0-9]/g, '');
});

document.addEventListener('DOMContentLoaded', function(){
    const jenjang_pendidikan = document.getElementById('jenjang_pendidikan');
    const id_jenjang = document.getElementById('id_jenjang');
    const hasilJenjang = document.getElementById('hasilJenjang');
    const errorJenjang = document.getElementById('errorJenjang');
    const jurusan = document.getElementById('jurusan');

    let daftarJenjang = [];

    fetch('/api/jenjang-pendidikan')
    .then(function(response){
        return response.json();
    })
    .then(function(data){
        daftarJenjang = data;
        console.log('Respons API : ', data);
    })
    .catch(function(error){
        console.log('Terjadi kesalahan:', error);
    });

    jenjang_pendidikan.addEventListener('input', function(){
        const keyword = this.value.toLowerCase().trim();

        hasilJenjang.innerHTML = '';
        id_jenjang.value = '';

        jurusan.disabled = true;

        if(keyword === ''){
            return;
        }

        const hasil = daftarJenjang.filter(function(item){
            return item.name.toLowerCase().includes(keyword);
        });

        hasil.forEach(function(item){
            const pilihan = document.createElement('div');
            pilihan.textContent = item.name;
            pilihan.addEventListener('click', function(){
                jenjang_pendidikan.value = item.name;
                id_jenjang.value = item.id;
                hasilJenjang.innerHTML = '';
                errorJenjang.textContent = '';
                if(jenjang_pendidikan.value === 'SMA' || jenjang_pendidikan === 'SMK' || jenjang_pendidikan === 'S1' || jenjang_pendidikan === 'S2' || jenjang_pendidikan === 'S3' || jenjang_pendidikan === 'Profesi'){
                    jurusan.disabled = false;
                    jurusan.placeholder = 'Masukan jurusan.';
                }else{
                    jurusan.disabled = true;
                    jurusan.placeholder = 'Tidak perlu menginputkan jurusan.';
                }
            });
            hasilJenjang.appendChild(pilihan);
        });
    });

    const form = jenjang_pendidikan.closest('form');
    form.addEventListener('submit', function(event){
        let valid = true;
        if(id_jenjang.value === ''){
            event.preventDefault();
            errorJenjang.textContent = 'Silahkan pilih jenjang pendidikan dari daftar yang tersedia.';
            valid = false;
        }else{
            errorJenjang.textContent = '';
        }

        if(!valid){
            event.preventDefault();
            if(id_jenjang.value === ''){
                jenjang_pendidikan.focus();
            }
        }
    });
}); 