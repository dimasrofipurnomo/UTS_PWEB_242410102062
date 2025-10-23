<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginPost(Request $request)
    {
        $username = trim($request->input('username'));
        $password = trim($request->input('password'));

        if ($username === '' || $password === '') {
        return redirect()->route('login')->with('error', 'Username dan password wajib diisi.');
    }
    if ($username === 'dimas' && $password === 'utspweb') {
        return redirect()->route('dashboard', ['username' => $username]);
    }
        return redirect()->route('login')->with('error', 'Username atau password salah.');
    }

    public function dashboard(Request $request)
    {
        $username = $request->query('username');
        $tugas = $this->getTugas();
        $mataKuliah = $this->getMataKuliah();

        $pengumuman = [
            'Kuliah daring tangal 23 - 27 Oktober 2025',
        ];

        $statistik = [
            ['label' => 'Mata Kuliah', 'jumlah' => count($mataKuliah)],
            ['label' => 'Tugas Belum Selesai', 'jumlah' => collect($tugas)->where('status', 'Belum')->count()],
            ['label' => 'Tugas Selesai', 'jumlah' => collect($tugas)->where('status', 'Selesai')->count()],
            ['label' => 'Pengumuman', 'jumlah' => count($pengumuman)],
        ];

        $tugasTerdekat = collect($tugas)->map(function ($item) {
            return [
                'judul' => $item['judul'],
                'deadline' => $item['deadline'],
            ];
        });

        return view('dashboard', compact(
            'username',
            'statistik',
            'pengumuman',
            'tugasTerdekat'
        ));
    }

    public function pengelolaan()
    {
        $tugas = $this->getTugas();
        $mataKuliah = $this->getMataKuliah();

        $progress = [
            'total' => count($tugas),
            'selesai' => collect($tugas)->where('status', 'selesai')->count(),
        ];

        return view('pengelolaan', compact(
            'tugas',
            'mataKuliah',
            'progress'
        ));
    }

    public function profile(Request $request)
    {
        $username = $request->query('username');

        $profil = [
            'username' => $username,
            'nama' => "Dimas Rofi'",
            'nim' => '242410102062',
            'jurusan' => 'Teknologi Informasi',
            'email' => 'dimasrofip@gmail.com',
        ];

        return view('profile', compact('profil'));
    }

    private function getTugas(): array
    {
        return [
            [
                'matkul' => 'Pemrograman Web',
                'judul' => 'UTS Pemrograman Web',
                'deadline' => '2025-10-23',
                'jam' => '23:59',
                'status' => 'Belum',
            ],
            [
                'matkul' => 'Metodologi Penelitian',
                'judul' => 'Laporan Projek',
                'deadline' => '2025-10-27',
                'jam' => '23:59',
                'status' => 'Belum',
            ],
            [
                'matkul' => 'Manajemen Resiko',
                'judul' => 'Laporan Progres',
                'deadline' => '2025-10-27',
                'jam' => '23:59',
                'status' => 'Belum',
            ],
        ];
    }

    private function getMataKuliah(): array
    {
        return [
            ['nama' => 'Pemrograman Web', 'dosen' => 'Pak Zarkasi', 'sks' => 3],
            ['nama' => 'Metodologi Penelitian', 'dosen' => 'Pak Ranggi', 'sks' => 2],
            ['nama' => 'Manajemen Resiko', 'dosen' => 'Pak Arief', 'sks' => 2],
        ];
    }
}
