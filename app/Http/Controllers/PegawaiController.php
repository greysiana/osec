<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::with('jabatan')
        ->select(
            'nama',
            'username',
            'id_jabatan',
            'foto',
            'status'
        )->get();
        $pegawaiTetap = Pegawai::where('status_kepegawaian','tetap')->count();
        $pegawaiKontrak = Pegawai::where('status_kepegawaian','kontrak')->count();
        $pegawaiMagang = Pegawai::where('status_kepegawaian','magang')->count();
        return view('admin.data-pegawai.data-pegawai', compact('pegawai', 'pegawaiTetap', 'pegawaiKontrak', 'pegawaiMagang'));
    }

    public function create()
    {
        $jabatan = Jabatan::all();
        return view('admin.data-pegawai.input-pegawai', compact('jabatan'));
    }

    public function uploadTemp(Request $request)
        {
            $request->validate([
                'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // Simpan foto ke folder sementara
            $path = $request->file('foto')->store('temp', 'public');

            // Mengembalikan informasi foto ke JavaScript
            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => asset('storage/' . $path),
                'name' => $request->file('foto')->getClientOriginalName(),
            ]);
        }

        
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'foto_temp' => 'required|string|starts_with:temp/',
            'foto_temp_name' => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'provinsi' => 'required|string|max:100',
            'kota_kabupaten' => 'required|string|max:100',
            'kecamatan' => 'required|string|max:100',
            'kelurahan' => 'required|string|max:100',
            'alamat' => 'required|string|max:100',
            'kode_pos' => 'required|digits:5',
            'jenjang_pendidikan' => 'required',
            'jurusan' => 'string',
            'email' => 'required|email|unique:pegawai,email',
            'no_hp' => 'required|unique:pegawai,no_hp',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
            'status_kepegawaian' => 'required|in:tetap,kontrak,magang',
            'status' => 'required|in:aktif,nonaktif', 
            'tanggal_masuk' => 'required|date',
            'password' => 'required|string|min:8|regex:/[A-Z]/|regex:/[[:punct:]]/|confirmed',
            'password_confirmation' => 'required',
        ], [
            'nama.required' => 'Nama wajib diisi',
            'foto.required' => 'Foto wajib diisi.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tempat_lahir.required' => 'Tempat lahir harus dipilih dari daftar yang tersedia.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'provinsi.required' => 'Alamat provinsi wajib diisi',
            'kota_kabupaten.required' => 'Alamat kota atau kabupaten wajib diisi',
            'kecamatan.required' => 'Alamat kecamatan wajib diisi',
            'kelurahan.required' => 'Alamat kelurahan wajib diisi',
            'kode_pos.requiere' => 'Kode pos wajib diisi',
            'kode_pos.digits' => 'Kode pos harus terdiri dari 5 angka.',
            'alamat.required' => 'Alamat wajib diisi',
            'alamat.max' => 'Alamat maksimal 100 karakter', 
            'kode_pos.required' => 'Kode pos wajib diisi',
            'jenjang_pendidikan.required' => 'Pendidikan terakhir wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email harus sesuai.',
            'email.unique' => 'Email sudah terdaftar, silahkan gunakan email yang lain',
            'no_hp.required' => 'No hp wajib diisi',
            'no_hp.unique' => 'No hp sudah digunakan, silahkan masukan no hp yang lain',
            'id_jabatan.required' => 'Jabatan wajib dipilih',
            'status_kepegawaian.required' => 'Status kepegawaian wajib dipilih.',
            'status.required' => 'Status wajib dipilih.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password minimal 1 huruf besar dan minimal 1 tanda baca.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $pegawaiTerakhir = Pegawai::orderBy('id_pegawai','desc')->first();
        $nomor = $pegawaiTerakhir ? (int) substr($pegawaiTerakhir->kode_pegawai, 4) + 1 : 1;
        $kodePegawai = 'PGWC' . str_pad($nomor, 3, '0', STR_PAD_LEFT);

        $namaDepan = strtolower(explode(' ', trim($request->nama))[0]);
        $username = $namaDepan . str_pad($nomor,3,'0', STR_PAD_LEFT);

            // 2. Ambil lokasi foto sementara
        $fotoSementara = $request->foto_temp;

        // 3. Pastikan file benar-benar tersedia
        if (!Storage::disk('public')->exists($fotoSementara)) {
            return back()
                ->withInput()
                ->withErrors([
                    'foto_temp' => 'Foto sementara tidak ditemukan. Silakan unggah kembali.'
                ]);
        }

        // 4. Ambil ekstensi foto
        $ekstensi = pathinfo($fotoSementara, PATHINFO_EXTENSION);

        // 5. Buat nama file baru
        $namaFoto = \Illuminate\Support\Str::uuid() . '.' . $ekstensi;

        // 6. Tentukan lokasi tujuan
        $fotoTujuan = 'pegawai/' . $namaFoto;

        // 7. Pindahkan foto dari temp ke pegawai
        Storage::disk('public')->move($fotoSementara, $fotoTujuan);

        // 8. Siapkan data pegawai
        $data = $request->except([
            'foto_temp',
            'foto_temp_name'
        ]);

        $data['foto'] = $fotoTujuan;
        

        Pegawai::create([
            'nama' => $request->nama,
            'foto' => $fotoTujuan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kota_kabupaten,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
            'alamat' => $request->alamat,
            'kode_pos' => $request->kode_pos,
            'pendidikan_terakhir' => $request->jenjang_pendidikan,
            'jurusan' => $request->jurusan,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'id_jabatan' => $request->id_jabatan,
            'kode_pegawai' => $kodePegawai,
            'username' => $username,
            'status_kepegawaian' => $request->status_kepegawaian,
            'status' => $request->status,
            'tanggal_masuk' => $request->tanggal_masuk,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.data-pegawai')->with('success', 'Data pegawai berhasil ditambahkan.');
    }
}
