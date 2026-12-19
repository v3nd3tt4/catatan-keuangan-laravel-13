<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $userId = auth()->id();

        // Ringkasan bulan ini
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $monthTransactions = Transaction::where('user_id', $userId)
            ->whereBetween('date', [$monthStart, $monthEnd])
            ->get();

        $monthIncome = $monthTransactions->where('type', 'income')->sum('amount');
        $monthExpense = $monthTransactions->where('type', 'expense')->sum('amount');
        $monthBalance = $monthIncome - $monthExpense;

        // Ringkasan bulan lalu untuk perbandingan
        $previousMonthStart = now()->subMonthNoOverflow()->startOfMonth();
        $previousMonthEnd = now()->subMonthNoOverflow()->endOfMonth();

        $previousMonthTransactions = Transaction::where('user_id', $userId)
            ->whereBetween('date', [$previousMonthStart, $previousMonthEnd])
            ->get();

        $previousMonthIncome = (float) $previousMonthTransactions->where('type', 'income')->sum('amount');
        $previousMonthExpense = (float) $previousMonthTransactions->where('type', 'expense')->sum('amount');
        $previousMonthBalance = $previousMonthIncome - $previousMonthExpense;

        $monthComparison = [
            'income' => $this->comparison((float) $monthIncome, $previousMonthIncome),
            'expense' => $this->comparison((float) $monthExpense, $previousMonthExpense),
            'balance' => $this->comparison((float) $monthBalance, $previousMonthBalance),
        ];

        // Total keseluruhan
        $allTransactions = Transaction::where('user_id', $userId)->get();
        $totalIncome = $allTransactions->where('type', 'income')->sum('amount');
        $totalExpense = $allTransactions->where('type', 'expense')->sum('amount');
        $totalBalance = $totalIncome - $totalExpense;

        // Transaksi terbaru
        $recentTransactions = Transaction::where('user_id', $userId)
            ->with('category')
            ->latest('date')
            ->latest('id')
            ->take(5)
            ->get();

        $todayTransactions = Transaction::where('user_id', $userId)
            ->whereDate('date', today())
            ->where('type', 'expense')
            ->sum('amount');

        // Kategori dengan transaksi terbanyak
        $topCategories = Category::where('user_id', $userId)
            ->with('transactions')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'type' => $category->type,
                    'color' => $category->color,
                    'total' => $category->transactions->sum('amount'),
                    'count' => $category->transactions->count(),
                ];
            })
            ->sortByDesc('total')
            ->take(6);

        // Data grafik sesuai periode terpilih
        $periodLabels = [
            'week' => 'Minggu Ini',
            'month' => 'Bulan Ini',
            'year' => 'Tahun Ini',
        ];
        $period = $request->query('period', 'month');
        if (! array_key_exists($period, $periodLabels)) {
            $period = 'month';
        }

        $chart = $this->chartData($userId, $period);
        $periodSummary = [
            'income' => array_sum($chart['income']),
            'expense' => array_sum($chart['expense']),
        ];
        $periodSummary['balance'] = $periodSummary['income'] - $periodSummary['expense'];
        $periodLabel = $periodLabels[$period];

        return view('dashboard', compact(
            'monthIncome',
            'monthExpense',
            'monthBalance',
            'previousMonthIncome',
            'previousMonthExpense',
            'previousMonthBalance',
            'monthComparison',
            'totalIncome',
            'totalExpense',
            'totalBalance',
            'recentTransactions',
            'topCategories',
            'todayTransactions',
            'period',
            'periodLabel',
            'chart',
            'periodSummary',
        ));
    }

    /**
     * Hitung perbandingan nilai saat ini terhadap nilai sebelumnya.
     */
    private function comparison(float $current, float $previous): array
    {
        $difference = $current - $previous;
        $isNew = $previous == 0.0 && $current > 0.0;

        if ($previous == 0.0) {
            $percent = $current == 0.0 ? 0.0 : ($current > 0 ? 100.0 : -100.0);
        } else {
            $percent = ($difference / abs($previous)) * 100;
        }

        return [
            'current' => $current,
            'previous' => $previous,
            'difference' => $difference,
            'percent' => round($percent, 1),
            'direction' => $difference > 0 ? 'up' : ($difference < 0 ? 'down' : 'flat'),
            'is_new' => $isNew,
        ];
    }

    /**
     * Siapkan data grafik arus kas per bucket untuk periode minggu/bulan/tahun.
     */
    private function chartData(int $userId, string $period): array
    {
        $now = now();
        $buckets = [];

        if ($period === 'week') {
            $start = $now->copy()->startOfWeek();
            $end = $now->copy()->endOfWeek();
            $dayNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

            for ($i = 0; $i < 7; $i++) {
                $date = $start->copy()->addDays($i);
                $buckets[$date->toDateString()] = [
                    'label' => $dayNames[$date->dayOfWeekIso - 1],
                    'tooltip' => $date->locale('id')->translatedFormat('l, j F Y'),
                ];
            }

            $groupKey = fn ($transaction) => $transaction->date->toDateString();
        } elseif ($period === 'year') {
            $start = $now->copy()->startOfYear();
            $end = $now->copy()->endOfYear();
            $shortMonths = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $fullMonths = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            for ($month = 1; $month <= 12; $month++) {
                $buckets[sprintf('%04d-%02d', $now->year, $month)] = [
                    'label' => $shortMonths[$month],
                    'tooltip' => $fullMonths[$month].' '.$now->year,
                ];
            }

            $groupKey = fn ($transaction) => $transaction->date->format('Y-m');
        } else {
            $start = $now->copy()->startOfMonth();
            $end = $now->copy()->endOfMonth();
            $lastDay = (int) $end->format('j');

            for ($day = 1; $day <= $lastDay; $day++) {
                $date = $start->copy()->day($day);
                $label = ($day === 1 || $day % 5 === 0 || $day === $lastDay) ? (string) $day : '';
                $buckets[$date->toDateString()] = [
                    'label' => $label,
                    'tooltip' => $date->locale('id')->translatedFormat('l, j F Y'),
                ];
            }

            $groupKey = fn ($transaction) => $transaction->date->toDateString();
        }

        $transactions = Transaction::where('user_id', $userId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get(['type', 'amount', 'date']);

        $grouped = $transactions->groupBy($groupKey);

        $labels = [];
        $tooltips = [];
        $income = [];
        $expense = [];

        foreach ($buckets as $key => $meta) {
            $items = $grouped->get($key, collect());

            $labels[] = $meta['label'];
            $tooltips[] = $meta['tooltip'];
            $income[] = (float) $items->where('type', 'income')->sum('amount');
            $expense[] = (float) $items->where('type', 'expense')->sum('amount');
        }

        return [
            'labels' => $labels,
            'tooltips' => $tooltips,
            'income' => $income,
            'expense' => $expense,
            'max' => max(1, max($income), max($expense)),
        ];
    }
}
