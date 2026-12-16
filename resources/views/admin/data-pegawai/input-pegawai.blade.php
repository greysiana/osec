<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{csrf_token()}}">
        <meta name="pegawai-upload-url" content="{{ route('pegawai.upload-temp') }}">
        <title>OSEC - Information System</title>
        <link rel="icon" type="image/png" href="{{asset('logo_osec.png')}}">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        @vite(['resources/css/app.css','resources/js/admin/data-pegawai/input-pegawai'])
    </head>
    <body> 
            <div class="container-input-pegawai">
                <div class="header-pegawai">
                    <a href="{{route('admin.data-pegawai')}}">
                        <button class="btn-kembali">Kembali</button>
                    </a>
                    <h2>Input Data Pegawai</h2>
                </div>
                <form action="{{route('pegawai.store')}}" method="POST" enctype="multipart/form-data" novalidate autocomplete="off">
                     @csrf
                    <div class="identitas">
                        <h3>A. Data Identitas</h3>
                        <div class="form-group"> 
                            <label for="nama" class="nama_pegawai">Nama Pegawai</label>
                            <span class="titik-dua">:</span>
                            <input type="text" id="nama" name="nama" value="{{old('nama')}}" placeholder="Masukan nama pegawai" maxlength="100" autocomplete="off" required>
                        </div>
                        @error('nama')
                            <small class="error-message">{{$message}}</small>
                        @enderror                    
                        <div class="form-group input-foto">
                            <label for="foto">Foto</label>
                            <span class="titik-dua">:</span>
                            <div class="tempat-foto">
                                <small class="keterangan_foto">Ukuran foto maksimal 2 MB.</small>
                                <div class="preview-foto" id="previewFoto">
                                    <img
                                        src="{{ old('foto_temp') ? asset('storage/' . old('foto_temp')) : '' }}"
                                        id="gambarPreview"
                                        alt="Preview Foto"
                                        style="{{ old('foto_temp') ? 'display:block;' : 'display:none;' }}"
                                    >
                                </div>
                                <div class="input-file-custom">
                                    <label for="foto" class="tombol-pilih-foto">Choose File</label>
                                    <span id="namaFileTerpilih">{{ old('foto_temp_name') ?: 'No file chosen' }}</span>
                                </div>
                                <input type="file" id="foto" accept="image/jpeg,image/png">
                                <input type="hidden" name="foto_temp" id="fotoTemp" value="{{ old('foto_temp') }}">
                                <input type="hidden" name="foto_temp_name" id="fotoTempName" value="{{ old('foto_temp_name') }}">
                            </div>
                        </div>
                        @error('foto')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <fieldset class="fieldset-jk">
                            <legend class="judul_jk">Jenis Kelamin</legend>
                            <span class="span_jk">:</span>
                            <div class="pilihan-jk-container">
                                <div class="pilihan_button_jk">
                                    <input type="radio" name="jenis_kelamin" id="laki-laki" value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'checked' : ''}}>
                                    <label for="laki-laki" class="pilihan_jk">Laki-laki</label>
                                </div>
                                <div class="pilihan_button_jk">
                                    <input type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : ''}}>
                                    <label for="perempuan" class="pilihan_jk">Perempuan</label>
                                </div>
                            </div>
                        </fieldset>
                        @error('jenis_kelamin')
                                <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="tempat_lahir">Tempat Lahir</label>
                            <span class="titik-dua">:</span>
                            <div class="input-tempat-lahir">
                                <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{old('tempat_lahir')}}" placeholder="Ketik dan pilih nama tempat lahir." autocomplete="off" required>
                                <input type="hidden" name="tempat_lahir_dipilih" id="tempat_lahir_dipilih" value="{{old('tempat_lahir_dipilih')}}">
                                <div class="hasil-search" id="hasilTempatLahir"></div>
                            </div>
                        </div>
                        <small class="error-message" id="errorTempatLahir"></small>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <span class="titik-dua">:</span>
                            <input type="text" id="tanggal_lahir" name="tanggal_lahir" value="{{old('tanggal_lahir')}}" placeholder="DD/MM/YYYY" autocomplete="off">
                        </div>
                        @error('tanggal_lahir')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <h4>Alamat Tinggal Sekarang</h4>
                        <div class="form-group">
                            <label for="provinsi">Provinsi</label>
                            <span class="titik-dua">:</span>
                            <div class="tempat-provinsi">
                                <input type="text" name="provinsi" id="provinsi" value="{{old('provinsi')}}" placeholder="Ketik dan pilih nama provinsi." autocomplete="off" required>
                                <input type="hidden" name="id_provinsi" id="idProvinsi" value="{{old('id_provinsi')}}">
                                <div class="hasil-provinsi" id="hasilProvinsi"></div>
                                <small class="pesan-error" id="errorProvinsi"></small>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="kotaKabupaten">Kota / Kabupaten</label>
                            <span class="titik-dua">:</span>
                            <div class="tempat-kota">
                                <input type="text" name="kota_kabupaten" id="kotaKabupaten" value="{{old('kota_kabupaten')}}" placeholder="Pilih provinsi terlebih dahulu." autocomplete="off" disabled required>
                                <input type="hidden" name="id_kabupaten" id="idKabupaten" value="{{old('id_kabupaten')}}">
                                <div class="hasil-kota" id="hasilKota"></div>
                                <small class="pesan-error" id=errorKota></small>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="kecamatan">Kecamatan</label>
                            <span class="titik-dua">:</span>
                            <div class="tempat-kecamatan">
                                <input type="text" name="kecamatan" id="kecamatan" value="{{old('kecamatan')}}" placeholder="Pilih Kota atau Kabupaten terlebih dahulu." autocomplete="off" disabled required>
                                <input type="hidden" name="id_kecamatan" id="idKecamatan" value="{{old('id_kecamatan')}}">
                                <div class="hasil-kecamatan" id="hasilKecamatan"></div>
                                <small class="pesan-error" id="errorKecamatan"></small>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="kelurahan">Kelurahan</label>
                            <span class="titik-dua">:</span>
                            <div class="tempat-kelurahan">
                                <input type="text" name="kelurahan" id="kelurahan" value="{{old('kelurahan')}}" placeholder="Pilih kecamatan terlebih dahulu." autocomplete="off" disabled required>
                                <input type="hidden" name="id_kelurahan" id="idKelurahan" value="{{old('id_kelurahan')}}">
                                <div class="hasil-kelurahan" id="hasilKelurahan"></div>
                                <small class="pesan-error" id="errorKelurahan"></small>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <span class="titik-dua">:</span>
                            <textarea name="alamat" class="alamat" id="alamat" rows="2" value="{{old('alamat')}}"></textarea>
                        </div>
                        @error('alamat')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="kode_pos">Kode Pos</label>
                            <span class="titik-dua">:</span>
                            <input type="text" name="kode_pos" id="kode_pos" autocomplete="off" value="{{old('kode_pos')}}">
                        </div>
                        @error('kode_pos')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="pendidikan">
                        <h3>B. Data Pendidikan</h3>
                        <div class="form-group">
                            <label for="jenjang_pendidikan">Pendidikan Terakhir</label>
                            <span class="titik-dua">:</span>
                            <div class="jenjang-pendidikan">
                                <input type="text" name="jenjang_pendidikan" id="jenjang_pendidikan" value="{{old('jenjang_pendidikan')}}" placeholder="ketik huruf dan pilih jenjang." autocomplete="off" required>
                                <input type="hidden" name="id_jenjang" id="id_jenjang" value="{{old('id_jenjang')}}">
                                <div class="hasil-jenjang" id="hasilJenjang"></div>
                                <small class="pesan-error" id="errorJenjang"></small>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="jurusan">Jurusan</label>
                            <span class="titik-dua">:</span>
                            <input type="text" name="jurusan" id="jurusan" autocomplete="off" value="{{old('jurusan')}}" disabled placeholder="Pilih pendidikan terakhir terlebih dahulu.">
                        </div>
                    </div>
                    <div class="kontak">
                        <h3>C. Kontak Pegawai</h3>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <span class="titik-dua">:</span>
                            <input type="email" name="email" id="email" value="{{old('email')}}" autocomplete="off" placeholder="example@email.com">
                        </div>
                        @error('email')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="no_hp">No Hp</label>
                            <span class="titik-dua">:</span>
                            <input type="text" name="no_hp" id="no_hp" value="{{old('no_hp')}}" placeholder="081234567891">
                        </div>
                        @error('no_hp')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="kepegawaian">
                        <h3>D. Data Kepegawaian</h3>
                        <div class="form-group">
                            <label for="toggleJabatan">Jabatan</label>
                            <span class="titik-dua">:</span>
                            <div class="custom-combobox" id="comboboxJabatan">
                                <input type="hidden" name="id_jabatan" id="idJabatan" value="{{old('id_jabatan')}}">
                                <button type="button" class="combobox-toggle" id="toggleJabatan">
                                    <span id="teksJabatan" data-desktop="-- Pilih Jabatan --" data-mobile="-- Pilih --">
                                        @if(old('id_jabatan'))
                                            {{$jabatan->firstWhere('id_jabatan', old('id_jabatan'))?->nama_jabatan ?? '-- Pilih Jabatan --'}}
                                        @else
                                            -- Pilih Jabatan --
                                        @endif
                                    </span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                                <div class="combobox-options" id="pilihanJabatan">
                                    @foreach($jabatan as $item)
                                        <div class="comboboxJabatan-option" data-value="{{$item->id_jabatan}}">
                                            {{$item->nama_jabatan}}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @error('id_jabatan')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="toggleStatusKepegawaian">Status Pegawai</label>
                            <span class="titik-dua">:</span>
                            <div class="custom-combobox" id="comboboxStatusKepegawaian">
                                <input type="hidden" name="status_kepegawaian" id="statusKepegawaian" value="{{old('status_kepegawaian')}}">
                                <button type="button" class="combobox-toggle" id="toggleStatusKepegawaian">
                                    <span id="teksStatusKepegawaian" data-desktop="-- Pilih Status Kepegawaian --" data-mobile="-- Pilih --">
                                        @if(old('status_kepegawaian') == 'tetap')
                                            Pegawai Tetap 
                                        @elseif(old('status_kepegawaian') == 'kontrak')
                                            Pegawai Kontrak 
                                        @elseif(old('status_kepegawaian') == 'magang')
                                            Pegawai Magang 
                                        @else 
                                            -- Pilihan Status Kepegawaian -- 
                                        @endif
                                    </span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                                <div class="combobox-options" id="pilihanStatusKepegawaian">
                                    <div class="comboboxKepegawaian-option" data-value="tetap">Pegawai Tetap</div>
                                    <div class="comboboxKepegawaian-option" data-value="kontrak">Pegawai Kontrak</div>
                                    <div class="comboboxKepegawaian-option" data-value="magang">Pegawai Magang</div>
                                </div>
                            </div>
                        </div>
                        @error('status_kepegawaian')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="toggleStatus">Status</label>
                            <span class="titik-dua">:</span>
                            <div class="custom-combobox" id="comboboxStatus">
                                <input type="hidden" name="status" id="status" value="{{old('status')}}">
                                <button type="button" class="combobox-toggle" id="toggleStatus">
                                    <span id="teksStatus" data-desktop="-- Pilih Status --" data-mobile="-- Pilih --">
                                        @if(old('status') == 'aktif') 
                                            Aktif 
                                        @elseif(old('status') == 'nonaktif') 
                                            Nonaktif
                                        @else
                                            -- Pilih Status --
                                        @endif
                                    </span>
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                                <div class="combobox-options" id="pilihanStatus">
                                    <div class="combobox-option" data-value="aktif">Aktif</div>
                                    <div class="combobox-option" data-value="nonaktif">Nonaktif</div>
                                </div>
                            </div>
                        </div>
                        @error('status')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="tanggal_masuk">Tanggal Masuk</label>
                            <span class="titik-dua">:</span>
                            <input class="tanggal_masuk" type="text" name="tanggal_masuk" id="tanggal_masuk" value="{{old('tanggal_masuk')}}" placeholder="DD/MM/YYYY" autocomplete="off">
                        </div>
                        @error('tanggal_masuk')
                            <small class="error-message">{{$message}}</small>
                        @enderror        
                        <div class="form-group">
                            <label for="password">Password</label>
                            <span class="span-password">:</span>
                            <div class="tempat-password">
                                <small class="pemberitahuan">Password minimal 8 karakter dengan minimal 1 huruf besar dan minimal 1 tanda baca.</small>  
                                <div class="pwd">
                                    <input type="password" name="password" id="password" required>
                                    <div class="mata">
                                        <i class="fa-solid fa-eye-slash" id="hidePassword"></i>
                                        <i class="fa-solid fa-eye" id="showPassword"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @error('password')
                                <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <span class="titik-dua">:</span>
                            <div class="pwd">
                                <input type="password" name="password_confirmation" id="password_confirmation" required>
                                <div class="mata">
                                    <i class="fa-solid fa-eye-slash" id="hidePasswordConfirm"></i>
                                    <i class="fa-solid fa-eye" id="showPasswordConfirm"></i>
                                </div>
                            </div>
                        </div>
                        @error('password_confirmation')
                            <small class="error_message">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="aksi">
                        <button class="btn-batal" type="button" id="btnBatal">Batal</button>
                        <button class="btn-simpan" type="submit">Simpan</button>
                    </div>
                </form>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
            <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    </body>
</html>