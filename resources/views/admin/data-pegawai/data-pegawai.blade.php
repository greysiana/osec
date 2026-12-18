<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
        @vite(['resources/css/app.css','resources/js/admin/data-pegawai/data-pegawai.js'])
    </head>
    <body> 
        @extends('admin.navigation') 
        @section('content')
            <div class="container-content"> 
                <h2>Data Pegawai</h2>  
                <div class="kategori-pegawai">
                    <div class="kategori">
                        <h4 class="tetap">Pegawai Tetap</h4>
                        <span class="titik-dua">:</span>
                        <span>{{$pegawaiTetap}}</span>
                    </div>
                    <div class="kategori">
                        <h4>Pegawai Kontrak</h4>
                        <span class="titik-dua">:</span>
                        <span>{{$pegawaiKontrak}}</span>
                    </div>
                    <div class="kategori">
                        <h4>Pegawai Magang</h4>
                        <span class="titik-dua">:</span>
                        <span>{{$pegawaiMagang}}</span>
                    </div>
                </div>
                <div class="container-button-aksi">
                    <div class="cari-pegawai">
                        <input type="text" id="cariPegawai" placeholder="Cari data pegawai" autocomplete="off">
                    </div>
                    <div class="tambah-pegawai">
                        <a href="{{route('pegawai.create')}}">
                            <button>
                                <i class="fa-solid fa-plus"></i>
                                <span>Tambah Pegawai</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="tabel-data-pegawai">
                    <table class="tabel-pegawai" id="tabelPegawai">
                        <thead>
                            <tr>
                                <th>No</th> 
                                <th>Nama</th>
                                <th>Foto</th>
                                <th>Jabatan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pegawai as $data)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$data->nama}}</td>
                                    <td>
                                        @if($data->foto)
                                            <img 
                                                src="{{asset('storage/' . $data->foto)}}" 
                                                alt="Foto {{ $data->nama}}"
                                                class="foto-pegawai"
                                            >
                                        @else
                                         <span class="tanpa-foto">Tidak ada foto</span>
                                        @endif
                                    </td>
                                    <td>{{$data->jabatan->nama_jabatan ?? '-' }}</td>
                                    <td>{{$data->status}}</td>
                                    <td>
                                        <button class="baca">
                                            <i class="fa-solid fa-eye"></i>
                                            Detil
                                        </button>
                                        <button class="ubah">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            Ubah
                                        </button>
                                        <button class="hapus">
                                            <i class="fa-solid fa-trash"></i>
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            <tr id="pesanTidakDitemukan">
                                <td colspan="6">
                                    Data tidak berhasil ditemukan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="daftar-card-pegawai">
                    @forelse ($pegawai as $data)
                        <div class="card-pegawai" data-nama="{{ $data->nama }}" data-jabatan="{{ $data->jabatan->nama_jabatan ?? '-' }}" data-status="{{ $data->status }}">           
                            {{-- Foto Pegawai --}}
                            <div class="foto-card">
                                @if (!empty($data->foto))
                                    <img
                                        src="{{ asset('storage/' . $data->foto) }}"
                                        alt="Foto {{ $data->nama }}"
                                    >
                                @else
                                    <i class="fa-solid fa-user"></i>
                                @endif
                            </div>
                            {{-- Informasi Pegawai --}}
                            <div class="card-body">
                                <h3>{{ $data->nama }}</h3>
                                <div class="info-pegawai">
                                    <span>Jabatan</span>
                                    <span>:</span>
                                    <span>{{ $data->jabatan->nama_jabatan ?? '-' }}</span>
                                </div>
                                <div class="info-pegawai">
                                    <span>Status</span>
                                    <span>:</span>
                                    <span>{{ $data->status }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p>Belum ada data pegawai.</p>
                    @endforelse
                    <p id="tidakDitemukan" style="display:none;">Data Pegawai tidak ditemukan.</p>
                </div>
            </div>
        @endsection
    </body> 
</html>