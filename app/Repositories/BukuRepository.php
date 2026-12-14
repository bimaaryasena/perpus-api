<?php

namespace App\Repositories;

use App\Models\Buku;
use App\Repositories\Interfaces\BukuRepositoryInterface;

class BukuRepository implements BukuRepositoryInterface
{
    public function getAll()
    {
        return Buku::all();
    }

    public function getById($id)
    {
        return Buku::findOrFail($id);
    }

    public function create(array $data)
    {
        return Buku::create($data);
    }

    public function update($id, array $data)
    {
        $buku = Buku::findOrFail($id);
        $buku->update($data);
        return $buku;
    }

    public function delete($id)
    {
        $buku = Buku::findOrFail($id);
        return $buku->delete();
    }

    public function arsipkanBukulama(): int
    {
        $total = 0;

        Buku::where('tahun', '<', 2020)
            ->chunkById(100, function ($bukus) use (&$total) {
                $ids = $bukus->pluck('id');

                $jumlah = Buku::whereIn('id', $ids)
                    ->update(['status' => 'arsip']);

                $total += $jumlah;
            });

        return $total;
    }
}
