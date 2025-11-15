<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $userId = Auth::id();

        // total income & expense
        $income = Transaction::where('user_id', $userId)->where('type', 'income')->sum('amount');
        $expense = Transaction::where('user_id', $userId)->where('type', 'expense')->sum('amount');

        // Data per bulan untuk 6 bulan terakhir
        $start = Carbon::now()->startOfMonth()->subMonths(5);
        $data = Transaction::select(
                DB::raw("DATE_FORMAT(date, '%Y-%m') as month"),
                DB::raw("SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income"),
                DB::raw("SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense")
            )
            ->where('user_id', $userId)
            ->where('date', '>=', $start->toDateString())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // buat labels & series (pastikan bulan yang kosong juga tampil)
        $months = [];
        $incomeSeries = [];
        $expenseSeries = [];

        $period = [];
        for ($i = 0; $i < 6; $i++) {
            $m = $start->copy()->addMonths($i)->format('Y-m');
            $period[] = $m;
            $months[] = $start->copy()->addMonths($i)->format('M Y');
        }

        $map = $data->keyBy('month');

        foreach ($period as $p) {
            $incomeSeries[] = isset($map[$p]) ? (float)$map[$p]->income : 0;
            $expenseSeries[] = isset($map[$p]) ? (float)$map[$p]->expense : 0;
        }

        return view('reports.index', compact('income','expense','months','incomeSeries','expenseSeries'));
    }
}