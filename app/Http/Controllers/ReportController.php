<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $transactions = Transaction::where('user_id', auth()->id())
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->with('category')
            ->latest('date')
            ->latest('id')
            ->get();

        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $byCategory = $transactions->groupBy('category_id')->map(function ($group) {
            $first = $group->first();

            return [
                'category' => $first->category->name,
                'type' => $first->type,
                'total' => $group->sum('amount'),
                'count' => $group->count(),
            ];
        });

        return view('reports.index', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'byCategory',
            'startDate',
            'endDate'
        ));
    }

    public function byCategory()
    {
        $categories = Category::where('user_id', auth()->id())->get();

        $report = $categories->map(function ($category) {
            $transactions = $category->transactions()
                ->where('user_id', auth()->id())
                ->get();

            return [
                'category' => $category,
                'total' => $transactions->sum('amount'),
                'count' => $transactions->count(),
                'transactions' => $transactions,
            ];
        });

        return view('reports.by-category', compact('report'));
    }

    public function exportPdf(Request $request)
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $transactions = Transaction::where('user_id', auth()->id())
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->with('category')
            ->oldest('date')
            ->oldest('id')
            ->get();

        $incomeTransactions = $transactions->where('type', 'income');
        $expenseTransactions = $transactions->where('type', 'expense');

        $totalIncome = (float) $incomeTransactions->sum('amount');
        $totalExpense = (float) $expenseTransactions->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $incomeCount = $incomeTransactions->count();
        $expenseCount = $expenseTransactions->count();
        $transactionCount = $transactions->count();
        $periodDays = max(1, (int) $startDate->diffInDays($endDate) + 1);

        $averageTransaction = $transactionCount > 0
            ? ($totalIncome + $totalExpense) / $transactionCount
            : 0.0;
        $averageDailyExpense = $totalExpense / $periodDays;
        $expenseRatio = ($totalIncome + $totalExpense) > 0
            ? ($totalExpense / ($totalIncome + $totalExpense)) * 100
            : 0.0;
        $savingsRate = $totalIncome > 0
            ? ($balance / $totalIncome) * 100
            : null;

        $byCategory = $transactions->groupBy('category_id')->map(function ($group) use ($totalIncome, $totalExpense) {
            $first = $group->first();
            $type = $first->type;
            $total = (float) $group->sum('amount');
            $typeTotal = $type === 'income' ? $totalIncome : $totalExpense;

            return [
                'category' => $first->category->name,
                'color' => $first->category->color,
                'type' => $type,
                'total' => $total,
                'count' => $group->count(),
                'average' => $total / max(1, $group->count()),
                'percentage' => $typeTotal > 0 ? ($total / $typeTotal) * 100 : 0.0,
            ];
        })->sortByDesc('total')->values();

        $monthlyTrend = $transactions
            ->groupBy(fn ($transaction) => $transaction->date->format('Y-m'))
            ->map(function ($group, $month) {
                $income = (float) $group->where('type', 'income')->sum('amount');
                $expense = (float) $group->where('type', 'expense')->sum('amount');

                return [
                    'label' => Carbon::parse($month.'-01')->locale('id')->translatedFormat('F Y'),
                    'income' => $income,
                    'expense' => $expense,
                    'balance' => $income - $expense,
                ];
            })
            ->sortKeys()
            ->values();

        $topExpenses = $expenseTransactions->sortByDesc('amount')->take(5)->values();

        $user = auth()->user();

        $pdf = PDF::loadView('reports.pdf', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'incomeCount',
            'expenseCount',
            'transactionCount',
            'periodDays',
            'averageTransaction',
            'averageDailyExpense',
            'expenseRatio',
            'savingsRate',
            'byCategory',
            'monthlyTrend',
            'topExpenses',
            'startDate',
            'endDate',
            'user'
        ))->setPaper('a4', 'portrait');

        return $pdf->download(
            'Laporan_Transaksi_'.$startDate->format('d-m-Y').'_'.$endDate->format('d-m-Y').'.pdf'
        );
    }

    /**
     * Ambil rentang tanggal dari request dan pastikan urutannya valid.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolveDateRange(Request $request): array
    {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))
            : now()->startOfMonth();
        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))
            : now()->endOfMonth();

        if ($endDate->lt($startDate)) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        return [$startDate->startOfDay(), $endDate->startOfDay()];
    }
}
