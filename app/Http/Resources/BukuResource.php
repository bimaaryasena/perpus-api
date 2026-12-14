<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BukuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kategori_id' => $this->kategori_id,
            'judul' => $this->judul,
            'penulis' => $this->penulis,
            'tahun' => $this->tahun,
            'status' => $this->status,
            'kategori' => [
                'id' => $this->kategori?->id,
                'nama_kategori' =>$this->kategori?->nama_kategori,
            ],
        ];
    }
}
