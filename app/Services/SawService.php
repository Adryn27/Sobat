<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Obat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// use Illuminate\Support\Facades\DB;

class SawService
{
    // PERUBAHAN
    public function calculateSAW($days = 30)
    {
        $user = Auth::user();
        $startDate = now()->subDays($days);

        // 1. Rekap C1 (Volume) & C2 (Frekuensi) langsung di database agar ringan untuk data transaksi besar
        $penjualanStats = DB::table('detail_penjualans')
            ->join('penjualans', 'detail_penjualans.penjualan_id', '=', 'penjualans.id')
            ->where('penjualans.tenant_id', $user->tenant_id)
            ->where('penjualans.created_at', '>=', $startDate)
            ->select(
                'detail_penjualans.obat_id',
                DB::raw('SUM(detail_penjualans.jumlah) as total_volume'),
                DB::raw('COUNT(detail_penjualans.id) as total_frekuensi')
            )
            ->groupBy('detail_penjualans.obat_id')
            ->get()
            ->keyBy('obat_id');

        $obats = Obat::where('tenant_id', $user->tenant_id)->get();

        if ($obats->isEmpty()) {
            return $obats;
        }

        $bobot = Kriteria::where('tenant_id', $user->tenant_id)->first();

        $matrix = [];
        $max = [
            'c1' => 0,
            'c2' => 0,
        ];

        $minC3 = PHP_INT_MAX;

        foreach ($obats as $obat) {
            $stat = $penjualanStats->get($obat->id);

            // C1 Volume Penjualan
            $c1 = $stat ? (float) $stat->total_volume : 0;

            // C2 Frekuensi
            $c2 = $stat ? (int) $stat->total_frekuensi : 0;

            // C3 Rasio Stok (Cost) -> batas bawah 0.01 agar saat stok 0, minC3 tidak menjadi 0 atau tertimpa 1
            $stokMin = $obat->stok_maksimal * 0.5;
            $rawC3   = $stokMin > 0 ? ($obat->stok / $stokMin) : 0;
            $c3      = max($rawC3, 0.01);

            $matrix[$obat->id] = compact('c1', 'c2', 'c3');

            $max['c1'] = max($max['c1'], $c1);
            $max['c2'] = max($max['c2'], $c2);

            $minC3 = min($minC3, $c3);
        }

        $max['c1'] = $max['c1'] > 0 ? $max['c1'] : 1;
        $max['c2'] = $max['c2'] > 0 ? $max['c2'] : 1;

        foreach ($obats as $obat) {
            $m = $matrix[$obat->id];

            // NORMALISASI SAW
            $r1 = $m['c1'] / $max['c1'];
            $r2 = $m['c2'] / $max['c2'];

            // COST (dijamin selalu <= 1.0 karena $minC3 <= $m['c3'])
            $r3 = $minC3 / $m['c3'];

            // NILAI AKHIR
            $saw = ($r1 * $bobot->c1_volume) +
                ($r2 * $bobot->c2_frekuensi) +
                ($r3 * $bobot->c3_rasio);

            $obat->update([
                'nilai_saw' => round($saw, 4)
            ]);
        }

        return $obats;
    }
    // public function calculateSAW($days = 30)
    // {
    //     $user = Auth::user();
    //     $startDate = now()->subDays($days);

    //     // $obats = Obat::with(['detailPenjualan' => function ($q) use ($startDate) {
    //     //     $q->where('created_at', '>=', $startDate);
    //     // }])->get();
    //     $obats = Obat::where('tenant_id', $user->tenant_id)->with([
    //         'detailPenjualan' => function ($q) use ($startDate) {
    //             $q->whereHas('penjualan', function ($query) use ($startDate) {
    //                 $query->where('created_at', '>=', $startDate);
    //             });
    //         }
    //     ])->get();

    //     $bobot = Kriteria::where('tenant_id', $user->tenant_id)->first();

    //     $matrix = [];

    //     $max = [
    //         'c1' => 0,
    //         'c2' => 0,
    //     ];

    //     $minC3 = PHP_INT_MAX;

    //     foreach ($obats as $obat) {

    //         // C1 Volume Penjualan
    //         $c1 = $obat->detailPenjualan->sum('jumlah');

    //         // C2 Frekuensi
    //         $c2 = $obat->detailPenjualan->count();

    //         // C3 Rasio Stok (Cost)
    //         $stokMin = $obat->stok_maksimal * 0.5;
    //         $c3 = $stokMin > 0 ? ($obat->stok / $stokMin) : 0;
    //         // $rawC3   = $stokMin > 0 ? ($obat->stok / $stokMin) : 0;
    //         // $c3      = max($rawC3, 0.01);


    //         $matrix[$obat->id] = compact('c1','c2','c3');

    //         $max['c1'] = max($max['c1'], $c1);
    //         $max['c2'] = max($max['c2'], $c2);

    //         $minC3 = min($minC3, $c3);
    //     }

    //     $max['c1'] = $max['c1'] ?: 1;
    //     $max['c2'] = $max['c2'] ?: 1;
    //     $minC3 = $minC3 ?: 1;

    //     foreach ($obats as $obat) {

    //         $m = $matrix[$obat->id];

    //         // NORMALISASI SAW
    //         $r1 = $m['c1'] / $max['c1'];
    //         $r2 = $m['c2'] / $max['c2'];

    //         // COST
    //         $r3 = $m['c3'] > 0 ? ($minC3 / $m['c3']) : 1;
    //         // $r3 = $minC3 / $m['c3'];

    //         // NILAI AKHIR
    //         $saw =  ($r1 * $bobot->c1_volume) +
    //                 ($r2 * $bobot->c2_frekuensi) +
    //                 ($r3 * $bobot->c3_rasio);

    //         $obat->update([
    //             'nilai_saw' => $saw
    //         ]);
    //     }
    //     return $obats;
    // }
}