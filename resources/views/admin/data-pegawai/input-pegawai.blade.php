<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>OSEC - Information System</title>
        <link rel="icon" type="image/png" href="{{asset('logo_osec.png')}}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        @vite(['resources/css/app.css','resources/js/admin/data-pegawai/input-pegawai'])
    </head>
    <body> 
            <div class="container-input-pegawai">
                <div class="header">
                    <a href="{{route('admin.data-pegawai')}}">
                        <button class="btn-kembali">Kembali</button>
                    </a>
                    <h2>Input Data Pegawai</h2>
                </div>
                <form action="{{route('pegawai.store')}}" method="POST" enctype="multipart/form-data">
                     @csrf
                    <div class="identitas">
                        <h3>A. Data Identitas</h3>
                        <div class="form-group"> 
                            <label for="nama" class="nama_pegawai">Nama Pegawai</label>
                            <span>:</span>
                            <input type="text" id="nama" name="nama" value="{{old('nama')}}" placeholder="Masukan nama pegawai" maxlength="100" autocomplete="off" required>
                        </div>                     
                        <div class="form-group" class="input-foto">
                            <label for="foto">Foto</label>
                            <span>:</span>
                            <div class="tempat-foto">
                                <small class="keterangan_foto">Ukuran foto maksimal 2 MB.</small>
                                <div class="preview-foto" id="previewFoto">
                                    <img src=""
                                        id="gambarPreview"
                                        alt="Preview Foto"
                                        style="display:none;">
                                </div>
                                <input type="file" name="foto" id="foto" accept="image/*">
                            </div>
                        </div>
                        @error('foto')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="">Jenis Kelamin</label>
                            <span>:</span>
                            <div>
                                <input type="radio" name="jenis_kelamin" value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'checked' : ''}}>
                                <label for="" class="pilihan_jk">Laki-laki</label>
                            </div>
                            <div>
                                <input type="radio" name="jenis_kelamin" value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : ''}}>
                                <label for="" class="pilihan_jk">Perempuan</label>
                            </div>
                        </div>
                        @error('jenis_kelamin')
                                <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="">Tempat Lahir</label>
                            <span>:</span>
                            <div class="input-tempat-lahir">
                                <small class="keterangan_tempat_lahir">Ketik minimal 2 huruf untuk menampilkan nama daerah.</small>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{old('tempat_lahir')}}" placeholder="Masukkan tempat lahir.." autocomplete="off" required>
                                <div class="hasil-search" id="hasilTempatLahir"></div>
                            </div>
                        </div>
                        <small class="error-message" id="errorTempatLahir"></small>
                        <div class="form-group">
                            <label for="">Tanggal Lahir</label>
                            <span>:</span>
                            <input type="date" name="tanggal_lahir">
                        </div>
                        @error('tanggal_lahir')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <h4>Alamat Tinggal Sekarang</h4>
                        <div class="form-group">
                            <label for="">Provinsi</label>
                            <span>:</span>
                            <div class="tempat-provinsi">
                                <input type="text" name="provinsi" id="provinsi" placeholder="Masukan nama provinsi" autocomplete="off" required>
                                <div class="hasil-provinsi" id="hasilProvinsi"></div>
                            </div>
                        </div>
                    </div>
                    <div class="pendidikan">
                    </div>
                    <div class="kontak">
                    </div>
                    <div class="kepegawaian">
                        <h3>D. Data Kepegawaian</h3>
                        <div class="form-group">
                            <label for="">Jabatan</label>
                            <span>:</span>
                            <select name="id_jabatan" id="id_jabatan">
                                <option value="">-- Pilih Jabatan --</option>
                                @foreach($jabatan as $data)
                                    <option value="{{$data->id_jabatan}}" {{old('id_jabatan') == $data->id_jabatan ? 'selected' : ''}}>
                                        {{$data->nama_jabatan}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('id_jabatan')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="">Status Kepegawaian</label>
                            <span>:</span>
                            <select name="status_kepegawaian" id="status_kepegawaian">
                                <option value="">-- Pilih Status Kepegawaian --</option>
                                <option value="tetap" {{old('status_kepegawaian') == 'tetap' ? 'selected' : ''}}>Pegawai Tetap</option>
                                <option value="kontrak" {{old('status_kepegawaian') == 'kontrak' ? 'selected' : ''}}>Pegawai Kontrak</option>
                                <option value="magang" {{old('status_kepegawaian') == 'magang' ? 'selected' : ''}}>Pegawai Magang</option>
                            </select>
                        </div>
                        @error('status_kepegawaian')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="">Status</label>
                            <span>:</span>
                            <select name="status" id="status">
                                <option value="">-- Pilih Status --</option>
                                <option value="aktif" {{old('status') == 'aktif' ? 'selected' : ''}}>Aktif</option>
                                <option value="nonaktif" {{old('status') == 'nonaktif' ? 'selected' : ''}}>Nonaktif</option>
                            </select>
                        </div>
                        @error('status')
                            <small class="error-message">{{$message}}</small>
                        @enderror
                        <div class="form-group">
                            <label for="">Tanggal Masuk</label>
                            <span>:</span>
                            <input type="date" name="tanggal_masuk" id="tanggal_masuk" value="{{old('tanggal_masuk')}}">
                        </div>
                        @error('tanggal_masuk')
                            <small class="error-message">{{$message}}</small>
                        @enderror        
                        <div class="form-group">
                            <label for="">Password</label>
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
                            <label for="">Konfirmasi Password</label>
                            <span>:</span>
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
    </body>
</html>