<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use app\Jobs\SendPeminjamanEmail;
use Illuminate\Http\Request;

class PeminjamanControler extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string',
            'nama_peminjam' => 'required|string',
            'email' => 'required|email',

        ]);

        $buku = Buku::where('judul', $data['judul'])
            ->where('status', 'aktif')
            ->first();

        if (!$buku) {
            return response()->json([
                'message' => 'Buku tidak tersedia atau sudah dipinjam.',
            ], 404);
        }

        $peminjaman = Peminjaman::create([
            'buku_id' => $buku->id,
            'nama_peminjam' => $data['nama_peminjam'],
            'email' => $data['email'],
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam',
        ]);

        SendPeminjamanEmail::dispatch($peminjaman);

        return response()->json([
            'message' => 'Peminjaman berhasil dan email masuk ke antrian',
            'data' => $peminjaman->load($buku),
        ], 201);


    }
}
