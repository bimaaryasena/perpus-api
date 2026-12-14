<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:laporan-peminjaman')]
#[Description('Command description')]
class LaporanPeminjaman extends Command
{
    public function handle()
    {
        $total = \App\Models\Peminjaman::count();

        $this->info("Laporan Peminjaman");
        $this->info("Total Peminjaman: $total");

        \Illuminate\Support\Facades\Log::info("Laporan Peminjaman: Total$total");
    }
}
    