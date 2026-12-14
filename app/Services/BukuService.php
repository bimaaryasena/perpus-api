<?php

namespace App\Services;

use App\Repositories\Interfaces\BukuRepositoryInterface;

class BukuService
{
    protected BukuRepositoryInterface $bukuRepository;

    public  function __construct(BukuRepositoryInterface $bukuRepository)
    {
        $this->bukuRepository = $bukuRepository;
    }
    public function getAll()
    {
        return $this->bukuRepository->getAll();
    }
    public function getById($id)
    {
        return $this->bukuRepository->getById($id);
    }
    public function create(array $data)
    {
        return $this->bukuRepository->create($data);
    }
    public function update($id, array $data)
    {
        return $this->bukuRepository->update($id, $data);
    }
    public function delete($id)
    {
        return $this->bukuRepository->delete($id);
    }

    public function arsipkanBukulama(): int
    {
        return $this->bukuRepository->arsipkanBukulama();
    }

}




// namespace App\Services;

// use App\Repositories\Interfaces\BukuRepositoryInterface;
// use Illuminate\Support\Facades\Cache;

// class BukuService
// {
//     protected BukuRepositoryInterface $bukuRepository;

//     public function __construct(BukuRepositoryInterface $bukuRepository)
//     {
//         $this->bukuRepository = $bukuRepository;
//     }

//     // Mengambil semua buku dengan Redis Cache
//     public function getAll()
//     {
//         return Cache::remember('buku_all', 600, function () {
//             return $this->bukuRepository->getAll();
//         });
//     }

//     // Mengambil detail buku dengan Redis Cache
//     public function getById($id)
//     {
//         return Cache::remember("buku_{$id}", 600, function () use ($id) {
//             return $this->bukuRepository->getById($id);
//         });
//     }

//     // Menambahkan buku dan menghapus cache daftar buku
//     public function create(array $data)
//     {
//         $buku = $this->bukuRepository->create($data);

//         Cache::forget('buku_all');

//         return $buku;
//     }

//     // Mengubah buku dan menghapus cache terkait
//     public function update($id, array $data)
//     {
//         $buku = $this->bukuRepository->update($id, $data);

//         Cache::forget('buku_all');
//         Cache::forget("buku_{$id}");

//         return $buku;
//     }

//     // Menghapus buku dan menghapus cache terkait
//     public function delete($id)
//     {
//         $result = $this->bukuRepository->delete($id);

//         Cache::forget('buku_all');
//         Cache::forget("buku_{$id}");

//         return $result;
//     }
// }
