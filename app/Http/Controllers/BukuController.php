<?php

namespace App\Http\Controllers;


use App\Http\Resources\BukuResource;
use App\Services\BukuService;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    protected BukuService $bukuService;
    public function __construct(BukuService $bukuService)
    {
        $this->bukuService = $bukuService;
    }
    public function index()
    {
        $buku = $this->bukuService->getAll();
        return response()->json([
            'message' => 'Data buku berhasil diambil',
            'data' => BukuResource::collection($buku)
        ], 200);
    }
    public function show($id)
    {
        $buku = $this->bukuService->getById($id);
        return response()->json([
            'message' => 'Data buku berhasil ditemukan',
            'data' => new BukuResource($buku)
        ], 200);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun' => 'required|integer',
        ]);
        $buku = $this->bukuService->create($data);
        return response()->json([
            'message' => 'Buku berhasil ditambahkan',
            'data' => new BukuResource($buku)
        ], 201);
    }
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun' => 'required|integer',
        ]);
        $buku = $this->bukuService->update($id, $data);
        return response()->json([
            'message' => 'Buku berhasil diubah',
            'data' => new BukuResource($buku)
        ], 200);
    }
    public function destroy($id)
    {
        $this->bukuService->delete($id);
        return response()->json([
            'message' => 'Buku berhasil dihapus'
        ], 200);
    }

    public function arsipkanBukulama()
    {
        $total = $this->bukuService->arsipkanBukulama();
        return response()->json([
            'status' => 'success',
            'message' => "Buku lama berhasil diarsipkan",
            'total_arsip' => $total
        ], 200);
    }
}
