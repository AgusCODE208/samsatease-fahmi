<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bpkb;
use App\Models\Faktur;
use App\Models\Proses;
use App\Models\RekapKeuangan;
use App\Models\Stnk;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function DashboardAdmin()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        $startOfYear = Carbon::now()->startOfYear();

        // TODAY'S DATA
        // Faktur
        $todayFaktur = Faktur::whereDate('created_at', $today)->count();
        $todayFakturValue = Faktur::whereDate('created_at', $today)->sum('pajak');

        // Proses - HAPUS adm2 KARENA TIDAK ADA DI TABEL
        $todayProses = Proses::whereDate('created_at', $today)->count();
        $todayProsesAdm1 = Proses::whereDate('created_at', $today)->sum('adm1');
        // $todayProsesAdm2 = Proses::whereDate('created_at', $today)->sum('adm2'); // <-- HAPUS BARIS INI
        $todayProsesJasa = Proses::whereDate('created_at', $today)->sum('jasa');
        $todayProsesStck = Proses::whereDate('created_at', $today)->sum('stck');

        // STNK
        $todayStnk = Stnk::whereDate('created_at', $today)->count();
        $todayStnkPajak = Stnk::whereDate('created_at', $today)->sum('pajak');
        $todayStnkTotal = Stnk::whereDate('created_at', $today)->sum('total');

        // Rekap Keuangan
        $todayJumlah = RekapKeuangan::whereDate('tanggal', $today)->count();
        $todayJumlahTransfer = RekapKeuangan::whereDate('tanggal', $today)->sum('transfer');
        $todayJumlahTotalFaktur = RekapKeuangan::whereDate('tanggal', $today)->sum('total_faktur');
        $todayJumlahTotalStck = RekapKeuangan::whereDate('tanggal', $today)->sum('total_stck');
        $todayJumlahSisaUang = RekapKeuangan::whereDate('tanggal', $today)->sum('sisa_uang');
        $todayJumlahSisaKurang = RekapKeuangan::whereDate('tanggal', $today)->sum('sisa_kurang');

        // BPKB
        $todayBpkb = Bpkb::whereDate('created_at', $today)->count();

        // YESTERDAY COMPARISON
        $yesterdayFaktur = Faktur::whereDate('created_at', $yesterday)->count();
        $yesterdayStnk = Stnk::whereDate('created_at', $yesterday)->count();
        $yesterdayJumlah = RekapKeuangan::whereDate('tanggal', $yesterday)->sum('total_faktur');

        // WEEKLY DATA
        $weeklyFaktur = Faktur::whereBetween('created_at', [$startOfWeek, $today])->count();
        $weeklyStnk = Stnk::whereBetween('created_at', [$startOfWeek, $today])->count();
        $weeklyTotal = RekapKeuangan::whereBetween('tanggal', [$startOfWeek, $today])->sum('total_faktur');

        // MONTHLY DATA
        $monthlyFaktur = Faktur::whereBetween('created_at', [$startOfMonth, $today])->count();
        $monthlyStnk = Stnk::whereBetween('created_at', [$startOfMonth, $today])->count();
        $monthlyTotal = RekapKeuangan::whereBetween('tanggal', [$startOfMonth, $today])->sum('total_faktur');

        // YEARLY DATA
        $yearlyFaktur = Faktur::whereBetween('created_at', [$startOfYear, $today])->count();
        $yearlyStnk = Stnk::whereBetween('created_at', [$startOfYear, $today])->count();
        $yearlyTotal = RekapKeuangan::whereBetween('tanggal', [$startOfYear, $today])->sum('total_faktur');

        // RECENT TRANSACTIONS
        $recentFakturs = Faktur::with(['dealer', 'type', 'wilayah', 'stnk', 'proses'])
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentStnks = Stnk::with(['faktur.dealer', 'faktur.type'])
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentJumlahs = Faktur::with([
                'dealer',
                'type',
                'wilayah',
                'rekapKeuangan'
            ])
            ->whereNotNull('rekap_keuangan_id')
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // TOP DEALERS TODAY
        $topDealers = Faktur::select('dealers.nama_dealer', DB::raw('COUNT(fakturs.id) as total_transaksi'))
            ->join('dealers', 'fakturs.dealer_id', '=', 'dealers.id')
            ->whereDate('fakturs.created_at', $today)
            ->groupBy('dealers.id', 'dealers.nama_dealer')
            ->orderBy('total_transaksi', 'desc')
            ->take(5)
            ->get();

        // TODAY'S SUMMARY - HAPUS $todayProsesAdm2
        $todaySummary = [
            'total_transactions' => $todayFaktur + $todayProses + $todayStnk + $todayJumlah + $todayBpkb,
            'total_value' => $todayFakturValue +
                            $todayProsesAdm1 +
                            // $todayProsesAdm2 + // <-- HAPUS BARIS INI
                            $todayProsesJasa +
                            $todayProsesStck +
                            $todayStnkTotal +
                            $todayJumlahTotalFaktur,
            'average_pajak' => $todayFaktur > 0 ? $todayFakturValue / $todayFaktur : 0,
            'completed_rate' => $todayFaktur > 0 ? ($todayStnk / $todayFaktur) * 100 : 0,
            'total_stck' => $todayJumlahTotalStck,
        ];

        // CHART DATA
        $weekDays = [];
        $fakturChartData = [];
        $stnkChartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $weekDays[] = $date->format('D');

            $fakturCount = Faktur::whereDate('created_at', $date)->count();
            $stnkCount = Stnk::whereDate('created_at', $date)->count();

            $fakturChartData[] = $fakturCount;
            $stnkChartData[] = $stnkCount;
        }

        // COMPARISON
        $comparison = [
            'faktur' => [
                'today' => $todayFaktur,
                'yesterday' => $yesterdayFaktur,
                'change' => $yesterdayFaktur > 0 ? (($todayFaktur - $yesterdayFaktur) / $yesterdayFaktur) * 100 : ($todayFaktur > 0 ? 100 : 0)
            ],
            'stnk' => [
                'today' => $todayStnk,
                'yesterday' => $yesterdayStnk,
                'change' => $yesterdayStnk > 0 ? (($todayStnk - $yesterdayStnk) / $yesterdayStnk) * 100 : ($todayStnk > 0 ? 100 : 0)
            ],
            'total_value' => [
                'today' => $todayJumlahTotalFaktur,
                'yesterday' => $yesterdayJumlah,
                'change' => $yesterdayJumlah > 0 ? (($todayJumlahTotalFaktur - $yesterdayJumlah) / $yesterdayJumlah) * 100 : ($todayJumlahTotalFaktur > 0 ? 100 : 0)
            ]
        ];

        return view('admin.dashboard', compact(
            'today',
            'todayFaktur',
            'todayFakturValue',
            'todayProses',
            'todayProsesAdm1',
            'todayProsesJasa',
            'todayProsesStck',
            'todayStnk',
            'todayStnkPajak',
            'todayStnkTotal',
            'todayJumlah',
            'todayJumlahTransfer',
            'todayJumlahTotalFaktur',
            'todayJumlahTotalStck',
            'todayJumlahSisaUang',
            'todayJumlahSisaKurang',
            'todayBpkb',
            'weeklyFaktur',
            'weeklyStnk',
            'weeklyTotal',
            'monthlyFaktur',
            'monthlyStnk',
            'monthlyTotal',
            'yearlyFaktur',
            'yearlyStnk',
            'yearlyTotal',
            'recentFakturs',
            'recentStnks',
            'recentJumlahs',
            'topDealers',
            'todaySummary',
            'weekDays',
            'fakturChartData',
            'stnkChartData',
            'comparison'
        ));
    }
}
