<?php

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;

function createReportTransaction(User $user, Category $category, string $type, float $amount, string $date, ?string $description = null): Transaction
{
    return Transaction::create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'type' => $type,
        'amount' => $amount,
        'date' => $date,
        'description' => $description,
    ]);
}

test('report pdf export returns a valid pdf for the requested period', function () {
    $user = User::factory()->create();
    $incomeCategory = Category::create([
        'user_id' => $user->id,
        'name' => 'Gaji',
        'type' => 'income',
        'color' => '#10b981',
    ]);
    $expenseCategory = Category::create([
        'user_id' => $user->id,
        'name' => 'Makan',
        'type' => 'expense',
        'color' => '#ef4444',
    ]);

    createReportTransaction($user, $incomeCategory, 'income', 5000000, '2026-06-01', 'Gaji bulanan');
    createReportTransaction($user, $expenseCategory, 'expense', 150000, '2026-06-10', 'Makan siang');
    createReportTransaction($user, $expenseCategory, 'expense', 50000, '2026-07-05', 'Di luar periode');

    $response = $this->actingAs($user)->get(route('report.export-pdf', [
        'start_date' => '2026-06-01',
        'end_date' => '2026-06-30',
    ]));

    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
    $response->assertDownload('Laporan_Transaksi_01-06-2026_30-06-2026.pdf');

    $content = $response->getContent();
    expect($content)->toBeString()
        ->and($content)->toStartWith('%PDF-');
});

test('report pdf export handles a period without transactions', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('report.export-pdf', [
        'start_date' => '2026-01-01',
        'end_date' => '2026-01-31',
    ]));

    $response->assertOk();
    $response->assertHeader('content-type', 'application/pdf');
    $response->assertDownload('Laporan_Transaksi_01-01-2026_31-01-2026.pdf');
    expect($response->getContent())->toStartWith('%PDF-');
});

test('report pdf export normalizes reversed date range and supports multi-month report', function () {
    $user = User::factory()->create();
    $category = Category::create([
        'user_id' => $user->id,
        'name' => 'Transportasi',
        'type' => 'expense',
        'color' => '#6366f1',
    ]);

    createReportTransaction($user, $category, 'expense', 75000, '2026-05-15', 'Bensin');
    createReportTransaction($user, $category, 'expense', 120000, '2026-06-15', 'Servis');

    $response = $this->actingAs($user)->get(route('report.export-pdf', [
        'start_date' => '2026-06-30',
        'end_date' => '2026-05-01',
    ]));

    $response->assertOk();
    $response->assertDownload('Laporan_Transaksi_01-05-2026_30-06-2026.pdf');
    expect($response->getContent())->toStartWith('%PDF-');
});
