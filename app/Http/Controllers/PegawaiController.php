<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::with('jabatan')
        ->select(
            'nama',
            'username',
            'id_jabatan',
            'status'
        )->get();
        $pegawaiTetap = Pegawai::where('status_kepegawaian','tetap')->count();
        $pegawaiKontrak = Pegawai::where('status_kepegawaian','kontrak')->count();
        $pegawaiMagang = Pegawai::where('status_kepegawaian','magang')->count();
        return view('admin.data-pegawai', compact('pegawai', 'pegawaiTetap', 'pegawaiKontrak', 'pegawaiMagang'));
    }

    public function create()
    {
        $jabatan = Jabatan::all();
        return view('admin.data-pegawai.input-pegawai', compact('jabatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'provinsi' => 'required|string|max:100',
            'id_provinsi' => 'required|string',
            'kota_kabupaten' => 'required|string|max:100',
            'id_jabatan' => 'required|exists:jabatan,id_jabatan',
            'status_kepegawaian' => 'required|in:tetap,kontrak,magang',
            'status' => 'required|in:aktif,nonaktif', 
            'tanggal_masuk' => 'required|date',
            'password' => 'required|string|min:8|regex:/[A-Z]/|regex:/[[:punct:]]/|confirmed',
            'password_confirmation' => 'required',
        ], [
            'foto.required' => 'Foto wajib diisi.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tempat_lahir.required' => 'Tempat lahir harus dipilih dari daftar yang tersedia.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'provinsi.required' => 'Alamat provinsi wajib diisi',
            'kota_kabupaten.required' => 'Alamat kota atau kabupaten wajib diisi',
            'id_jabatan.required' => 'Jabatan wajib dipilih',
            'status_kepegawaian.required' => 'Status kepegawaian wajib dipilih.',
            'status.required' => 'Status wajib dipilih.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.regex' => 'Password minimal 1 huruf besar dan minimal 1 tanda baca.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $pegawaiTerakhir = Pegawai::orderBy('id_pegawai','desc')->first();
        $nomor = $pegawaiTerakhir ? (int) substr($pegawaiTerakhir->kode_pegawai, 4) + 1 : 1;
        $kodePegawai = 'PGWC' . str_pad($nomor, 3, '0', STR_PAD_LEFT);

        $namaDepan = strtolower(explode(' ', trim($request->nama))[0]);
        $username = $namaDepan . str_pad($nomor,3,'0', STR_PAD_LEFT);

        $namaFoto = null;
        if($request->hasFile('foto')){
            $namaFoto = $request->file('foto')->store('pegawai','public');
        }

        Pegawai::create([
            'nama' => $request->nama,
            'foto' => $namaFoto,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kota_kabupaten,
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
