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
});
document.addEventListener('DOMContentLoaded', function(){
    const inputTempat = document.getElementById('tempat_lahir');
    const hasilTempat = document.getElementById('hasilTempatLahir');
    const errorTempat = document.getElementById('errorTempatLahir');
    const form = document.querySelector('form');
    let daftarKota = [];
    let tempatDipilih = false;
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
        tempatDipilih = false;
        hasilTempat.innerHTML = '';
        if(keyword.length < 2){
            return;
        }
        const hasil = daftarKota.filter(function(kota){
            return kota.toLowerCase().includes(keyword);
        });
        hasil.slice(0, 10).forEach(function(kota){
            const option = document.createElement('div');
            option.textContent = kota;
            option.classList.add('item-search');
            option.addEventListener('click',function(){
                inputTempat.value = kota;
                tempatDipilih = true;
                hasilTempat.innerHTML = '';
                errorTempat.textContent = '';
                inputTempat.classList.remove('input-error');
            });
            hasilTempat.appendChild(option);
        });
    });
    form.addEventListener('submit', function(event){
        if(!tempatDipilih){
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
    let dataProvinsi = [];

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
        if(keyword === ''){
            return
        }
        const hasil = dataProvinsi.filter(function(item){
            return item.name.toLowerCase().includes(keyword);
        });
        hasil.forEach(function(item){
            const pilihan = document.createElement('div');
            pilihan.textContent = item.name;
            pilihan.addEventListener('click', function(){
                provinsi.value = item.name;
                hasilProvinsi.innerHTML = '';
            });
            hasilProvinsi.appendChild(pilihan);
        });
    });
});



