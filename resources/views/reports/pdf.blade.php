<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</title>
    <style>
        @page {
            margin: 28px 30px 32px 30px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9.5px;
            line-height: 1.45;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            vertical-align: top;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: #6b7280;
        }

        .text-income {
            color: #047857;
        }

        .text-expense {
            color: #b91c1c;
        }

        /* Header */
        .hero {
            background-color: #4338ca;
            color: #ffffff;
            border-radius: 8px;
        }

        .hero td {
            padding: 18px 20px;
        }

        .hero-title {
            width: 62%;
        }

        .hero-meta {
            width: 38%;
            text-align: right;
        }

        .brand {
            font-size: 7.5px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #c7d2fe;
        }

        .hero h1 {
            margin: 4px 0 3px 0;
            font-size: 19px;
            line-height: 1.2;
            color: #ffffff;
        }

        .hero .subtitle {
            font-size: 8.5px;
            color: #e0e7ff;
        }

        .period-label {
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #c7d2fe;
        }

        .period-value {
            margin-top: 3px;
            font-size: 11.5px;
            font-weight: bold;
            color: #ffffff;
        }

        .generated {
            margin-top: 3px;
            font-size: 7.5px;
            color: #e0e7ff;
        }

        /* Informasi pengguna & periode */
        .meta-card {
            margin-top: 10px;
            background-color: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
        }

        .meta-card td {
            padding: 9px 12px;
            width: 33.33%;
        }

        .meta-cell-border {
            border-left: 1px solid #e5e7eb;
        }

        .meta-label {
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 2px;
        }

        .meta-value {
            font-size: 9.5px;
            font-weight: bold;
            color: #111827;
            word-wrap: break-word;
        }

        /* Kartu ringkasan */
        .summary-wrap {
            margin-top: 12px;
        }

        .card-cell {
            width: 33.33%;
            padding: 0;
        }

        .card-spacer {
            width: 10px;
            padding: 0;
        }

        .card {
            border: 1px solid #e5e7eb;
            border-top: 3px solid #6366f1;
            border-radius: 6px;
            background-color: #ffffff;
        }

        .card td {
            padding-left: 12px;
            padding-right: 12px;
        }

        .card .card-label {
            padding-top: 10px;
            font-size: 7.5px;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #6b7280;
        }

        .card .card-value {
            padding-top: 3px;
            font-size: 14.5px;
            font-weight: bold;
            color: #111827;
        }

        .card .card-sub {
            padding-bottom: 10px;
            padding-top: 2px;
            font-size: 7.5px;
            color: #6b7280;
        }

        .card-income {
            border-color: #d1fae5;
            border-top: 3px solid #10b981;
            background-color: #f0fdf4;
        }

        .card-expense {
            border-color: #fee2e2;
            border-top: 3px solid #ef4444;
            background-color: #fef2f2;
        }

        .card-balance {
            border-color: #e0e7ff;
            border-top: 3px solid #4f46e5;
            background-color: #eef2ff;
        }

        /* Statistik */
        .stats {
            margin-top: 10px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background-color: #ffffff;
        }

        .stats td {
            width: 25%;
            padding: 9px 12px;
        }

        .stat-cell-border {
            border-left: 1px solid #e5e7eb;
        }

        .stat-label {
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            color: #6b7280;
        }

        .stat-value {
            margin-top: 2px;
            font-size: 11.5px;
            font-weight: bold;
            color: #111827;
        }

        .stat-sub {
            margin-top: 1px;
            font-size: 7.5px;
            color: #6b7280;
        }

        /* Judul bagian */
        .section {
            margin-top: 16px;
        }

        .section-keep {
            page-break-inside: avoid;
        }

        .section-head {
            page-break-inside: avoid;
            page-break-after: avoid;
            margin-bottom: 6px;
        }

        .section-title {
            font-size: 11.5px;
            font-weight: bold;
            color: #111827;
            border-left: 3px solid #4f46e5;
            padding-left: 8px;
            line-height: 1.3;
        }

        .section-desc {
            font-size: 8px;
            color: #6b7280;
            padding-left: 11px;
            margin-top: 2px;
        }

        /* Tabel data */
        .data-table {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table th {
            background-color: #f3f4f6;
            color: #4b5563;
            font-size: 7.5px;
            font-weight: bold;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            text-align: left;
            padding: 7px 8px;
            border-bottom: 1px solid #e5e7eb;
        }

        .data-table th.text-right {
            text-align: right;
        }

        .data-table th.text-center {
            text-align: center;
        }

        .data-table td {
            padding: 6px 8px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 8.5px;
            color: #374151;
            word-wrap: break-word;
        }

        .data-table tr.alt td {
            background-color: #f9fafb;
        }

        .data-table tr.total-row td {
            background-color: #f3f4f6;
            font-weight: bold;
            color: #111827;
            border-top: 1px solid #d1d5db;
            border-bottom: none;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        .badge {
            display: inline-block;
            padding: 1px 6px;
            border-radius: 8px;
            font-size: 7px;
            font-weight: bold;
        }

        .badge-income {
            background-color: #d1fae5;
            color: #047857;
        }

        .badge-expense {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .cat-name {
            font-weight: bold;
            color: #111827;
        }

        .cat-dot {
            font-size: 9px;
            margin-right: 3px;
        }

        .bar-track {
            width: 100%;
            height: 4px;
            background-color: #e5e7eb;
            border-radius: 2px;
            margin-top: 3px;
        }

        .bar-fill-income {
            height: 4px;
            background-color: #10b981;
            border-radius: 2px;
        }

        .bar-fill-expense {
            height: 4px;
            background-color: #ef4444;
            border-radius: 2px;
        }

        /* Empty state */
        .empty {
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            background-color: #f8fafc;
            padding: 24px 16px;
            text-align: center;
            margin-top: 12px;
        }

        .empty-title {
            font-size: 12px;
            font-weight: bold;
            color: #374151;
        }

        .empty-desc {
            margin-top: 4px;
            font-size: 8.5px;
            color: #6b7280;
        }

        /* Footer */
        .footer {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid #e5e7eb;
            font-size: 8px;
            color: #6b7280;
        }

        .footer-right {
            text-align: right;
        }

        .footer strong {
            color: #374151;
        }

        .no-break {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    {{-- Header --}}
    <table class="hero">
        <tr>
            <td class="hero-title">
                <div class="brand">Finance App</div>
                <h1>Laporan Transaksi Keuangan</h1>
                <div class="subtitle">Ringkasan pemasukan, pengeluaran, dan arus kas pribadi</div>
            </td>
            <td class="hero-meta">
                <div class="period-label">Periode Laporan</div>
                <div class="period-value">{{ $startDate->format('d M Y') }} &ndash; {{ $endDate->format('d M Y') }}</div>
                <div class="generated">Dibuat {{ now()->format('d M Y, H:i') }}</div>
            </td>
        </tr>
    </table>

    {{-- Informasi pengguna --}}
    <table class="meta-card">
        <tr>
            <td>
                <div class="meta-label">Nama Pengguna</div>
                <div class="meta-value">{{ $user->name }}</div>
            </td>
            <td class="meta-cell-border">
                <div class="meta-label">Email</div>
                <div class="meta-value">{{ $user->email }}</div>
            </td>
            <td class="meta-cell-border">
                <div class="meta-label">Rentang Waktu</div>
                <div class="meta-value">{{ $periodDays }} hari &bull; {{ $transactionCount }} transaksi</div>
            </td>
        </tr>
    </table>

    {{-- Kartu ringkasan --}}
    <div class="no-break">
        <table class="summary-wrap">
            <tr>
                <td class="card-cell">
                    <table class="card card-income">
                        <tr>
                            <td class="card-label">Total Pemasukan</td>
                        </tr>
                        <tr>
                            <td class="card-value text-income">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="card-sub">{{ $incomeCount }} transaksi masuk</td>
                        </tr>
                    </table>
                </td>
                <td class="card-spacer"></td>
                <td class="card-cell">
                    <table class="card card-expense">
                        <tr>
                            <td class="card-label">Total Pengeluaran</td>
                        </tr>
                        <tr>
                            <td class="card-value text-expense">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="card-sub">{{ $expenseCount }} transaksi keluar</td>
                        </tr>
                    </table>
                </td>
                <td class="card-spacer"></td>
                <td class="card-cell">
                    <table class="card card-balance">
                        <tr>
                            <td class="card-label">Selisih / Saldo</td>
                        </tr>
                        <tr>
                            <td class="card-value {{ $balance >= 0 ? 'text-income' : 'text-expense' }}">
                                {{ $balance >= 0 ? '+' : '-' }} Rp {{ number_format(abs($balance), 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="card-sub">
                                @if ($savingsRate !== null)
                                    Tingkat tabungan {{ number_format($savingsRate, 1, ',', '.') }}%
                                @else
                                    Belum ada pemasukan pada periode ini
                                @endif
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="stats">
            <tr>
                <td>
                    <div class="stat-label">Jumlah Transaksi</div>
                    <div class="stat-value">{{ $transactionCount }}</div>
                    <div class="stat-sub">{{ $incomeCount }} masuk &bull; {{ $expenseCount }} keluar</div>
                </td>
                <td class="stat-cell-border">
                    <div class="stat-label">Rata-rata Transaksi</div>
                    <div class="stat-value">Rp {{ number_format($averageTransaction, 0, ',', '.') }}</div>
                    <div class="stat-sub">per transaksi</div>
                </td>
                <td class="stat-cell-border">
                    <div class="stat-label">Rata-rata Pengeluaran / Hari</div>
                    <div class="stat-value">Rp {{ number_format($averageDailyExpense, 0, ',', '.') }}</div>
                    <div class="stat-sub">{{ $periodDays }} hari dalam periode</div>
                </td>
                <td class="stat-cell-border">
                    <div class="stat-label">Tingkat Tabungan</div>
                    <div class="stat-value {{ $savingsRate !== null && $savingsRate >= 0 ? 'text-income' : ($savingsRate !== null ? 'text-expense' : '') }}">
                        {{ $savingsRate === null ? '-' : number_format($savingsRate, 1, ',', '.').'%' }}
                    </div>
                    <div class="stat-sub">Rasio pengeluaran {{ number_format($expenseRatio, 1, ',', '.') }}%</div>
                </td>
            </tr>
        </table>
    </div>

    @if ($transactionCount === 0)
        <div class="empty">
            <div class="empty-title">Tidak ada transaksi pada periode ini</div>
            <div class="empty-desc">
                Tidak ditemukan transaksi antara {{ $startDate->format('d M Y') }} dan {{ $endDate->format('d M Y') }}.
            </div>
        </div>
    @else
        {{-- Rincian per kategori --}}
        @if ($byCategory->count() > 0)
            <div class="section {{ $byCategory->count() <= 12 ? 'section-keep' : '' }}">
                <div class="section-head">
                    <div class="section-title">Rincian per Kategori</div>
                    <div class="section-desc">Kontribusi setiap kategori terhadap total pemasukan atau pengeluarannya</div>
                </div>

                <table class="data-table">
                    <colgroup>
                        <col style="width: 28%;">
                        <col style="width: 12%;">
                        <col style="width: 8%;">
                        <col style="width: 16%;">
                        <col style="width: 17%;">
                        <col style="width: 19%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Tipe</th>
                            <th class="text-center">Trx</th>
                            <th class="text-right">Rata-rata</th>
                            <th class="text-right">Total</th>
                            <th>Porsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($byCategory as $item)
                            <tr class="{{ $loop->even ? 'alt' : '' }}">
                                <td>
                                    <span class="cat-dot" style="color: {{ $item['color'] }};">&#9679;</span>
                                    <span class="cat-name">{{ $item['category'] }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $item['type'] === 'income' ? 'badge-income' : 'badge-expense' }}">
                                        {{ $item['type'] === 'income' ? 'Masuk' : 'Keluar' }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $item['count'] }}</td>
                                <td class="text-right">Rp {{ number_format($item['average'], 0, ',', '.') }}</td>
                                <td class="text-right {{ $item['type'] === 'income' ? 'text-income' : 'text-expense' }}">
                                    <strong>Rp {{ number_format($item['total'], 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    <div>{{ number_format($item['percentage'], 1, ',', '.') }}%</div>
                                    <div class="bar-track">
                                        <div class="{{ $item['type'] === 'income' ? 'bar-fill-income' : 'bar-fill-expense' }}"
                                             style="width: {{ min(100, max(0, $item['percentage'])) }}%;"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Arus kas per bulan (jika periode mencakup lebih dari satu bulan) --}}
        @if ($monthlyTrend->count() > 1)
            <div class="section section-keep">
                <div class="section-head">
                    <div class="section-title">Arus Kas per Bulan</div>
                    <div class="section-desc">Perbandingan pemasukan dan pengeluaran tiap bulan dalam periode laporan</div>
                </div>

                <table class="data-table">
                    <colgroup>
                        <col style="width: 28%;">
                        <col style="width: 24%;">
                        <col style="width: 24%;">
                        <col style="width: 24%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th class="text-right">Pemasukan</th>
                            <th class="text-right">Pengeluaran</th>
                            <th class="text-right">Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($monthlyTrend as $month)
                            <tr class="{{ $loop->even ? 'alt' : '' }}">
                                <td><strong>{{ $month['label'] }}</strong></td>
                                <td class="text-right text-income">Rp {{ number_format($month['income'], 0, ',', '.') }}</td>
                                <td class="text-right text-expense">Rp {{ number_format($month['expense'], 0, ',', '.') }}</td>
                                <td class="text-right {{ $month['balance'] >= 0 ? 'text-income' : 'text-expense' }}">
                                    {{ $month['balance'] >= 0 ? '+' : '-' }} Rp {{ number_format(abs($month['balance']), 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Pengeluaran terbesar --}}
        @if ($topExpenses->count() > 0)
            <div class="section section-keep">
                <div class="section-head">
                    <div class="section-title">Pengeluaran Terbesar</div>
                    <div class="section-desc">Hingga 5 transaksi pengeluaran dengan nominal tertinggi pada periode ini</div>
                </div>

                <table class="data-table">
                    <colgroup>
                        <col style="width: 14%;">
                        <col style="width: 22%;">
                        <col style="width: 42%;">
                        <col style="width: 22%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th class="text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($topExpenses as $transaction)
                            <tr class="{{ $loop->even ? 'alt' : '' }}">
                                <td>{{ $transaction->date->format('d M Y') }}</td>
                                <td>
                                    <span class="cat-dot" style="color: {{ $transaction->category->color }};">&#9679;</span>
                                    {{ $transaction->category->name }}
                                </td>
                                <td>{{ $transaction->description ?: '-' }}</td>
                                <td class="text-right text-expense">
                                    <strong>- Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Daftar transaksi lengkap (format rekening koran) --}}
        <div class="section {{ $transactionCount <= 30 ? 'section-keep' : '' }}">
            <div class="section-head">
                <div class="section-title">Daftar Transaksi Lengkap</div>
                <div class="section-desc">Seluruh transaksi pada periode {{ $startDate->format('d M Y') }} &ndash; {{ $endDate->format('d M Y') }}, diurutkan dari tanggal paling awal dengan saldo berjalan</div>
            </div>

            <table class="data-table statement-table">
                <colgroup>
                    <col style="width: 4%;">
                    <col style="width: 11%;">
                    <col style="width: 17%;">
                    <col style="width: 32%;">
                    <col style="width: 12%;">
                    <col style="width: 12%;">
                    <col style="width: 12%;">
                </colgroup>
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th class="text-right">Debit (Rp)</th>
                        <th class="text-right">Kredit (Rp)</th>
                        <th class="text-right">Saldo (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @php $runningBalance = 0; @endphp
                    @foreach ($transactions as $transaction)
                        @php
                            $isIncome = $transaction->type === 'income';
                            $runningBalance += $isIncome ? (float) $transaction->amount : -(float) $transaction->amount;
                        @endphp
                        <tr class="{{ $loop->even ? 'alt' : '' }}">
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $transaction->date->format('d M Y') }}</td>
                            <td>
                                <span class="cat-dot" style="color: {{ $transaction->category->color }};">&#9679;</span>
                                {{ $transaction->category->name }}
                            </td>
                            <td>{{ $transaction->description ?: '-' }}</td>
                            <td class="text-right {{ $isIncome ? '' : 'text-expense' }}">
                                {{ $isIncome ? '-' : number_format($transaction->amount, 0, ',', '.') }}
                            </td>
                            <td class="text-right {{ $isIncome ? 'text-income' : '' }}">
                                {{ $isIncome ? number_format($transaction->amount, 0, ',', '.') : '-' }}
                            </td>
                            <td class="text-right {{ $runningBalance < 0 ? 'text-expense' : '' }}">
                                <strong>{{ number_format($runningBalance, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="4" class="text-right">Total</td>
                        <td class="text-right text-expense">{{ number_format($totalExpense, 0, ',', '.') }}</td>
                        <td class="text-right text-income">{{ number_format($totalIncome, 0, ',', '.') }}</td>
                        <td class="text-right {{ $balance >= 0 ? 'text-income' : 'text-expense' }}">
                            {{ number_format($balance, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        <table>
            <tr>
                <td>
                    Dokumen ini dibuat secara otomatis oleh <strong>Finance App</strong>.<br>
                    Laporan atas nama <strong>{{ $user->name }}</strong> ({{ $user->email }}).
                </td>
                <td class="footer-right">
                    Dicetak pada<br>
                    <strong>{{ now()->format('d M Y, H:i') }}</strong>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
