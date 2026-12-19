<?php

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Carbon;

afterEach(function () {
    Carbon::setTestNow();
});

function createDashboardTransaction(User $user, Category $category, string $type, float $amount, string $date): Transaction
{
    return Transaction::create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'type' => $type,
        'amount' => $amount,
        'date' => $date,
        'description' => 'Test '.$type,
    ]);
}

test('dashboard shows cashflow chart with month comparison', function () {
    Carbon::setTestNow('2026-06-15 10:00:00');

    $user = User::factory()->create();
    $incomeCategory = Category::create([
        'user_id' => $user->id,
        'name' => 'Gaji',
        'type' => 'income',
    ]);
    $expenseCategory = Category::create([
        'user_id' => $user->id,
        'name' => 'Makan',
        'type' => 'expense',
    ]);

    createDashboardTransaction($user, $incomeCategory, 'income', 500000, '2026-06-10');
    createDashboardTransaction($user, $expenseCategory, 'expense', 100000, '2026-06-12');
    createDashboardTransaction($user, $incomeCategory, 'income', 300000, '2026-05-10');
    createDashboardTransaction($user, $expenseCategory, 'expense', 80000, '2026-05-11');

    $response = $this->actingAs($user)->get(route('dashboard', ['period' => 'month']));

    $response->assertOk();
    $response->assertSee('Arus Kas');
    $response->assertSee('Bulan Ini');
    $response->assertSee('Minggu');
    $response->assertSee('Bulan');
    $response->assertSee('Tahun');
    $response->assertSee('Bulan lalu: Rp 300.000');
    $response->assertSee('66,7%');
    $response->assertSee('25,0%');
});

test('dashboard chart supports week and year periods', function () {
    Carbon::setTestNow('2026-06-15 10:00:00');

    $user = User::factory()->create();
    $category = Category::create([
        'user_id' => $user->id,
        'name' => 'Gaji',
        'type' => 'income',
    ]);
    createDashboardTransaction($user, $category, 'income', 500000, '2026-06-15');

    $this->actingAs($user)->get(route('dashboard', ['period' => 'week']))
        ->assertOk()
        ->assertSee('Minggu Ini');

    $this->actingAs($user)->get(route('dashboard', ['period' => 'year']))
        ->assertOk()
        ->assertSee('Tahun Ini');
});

test('dashboard falls back to month period for invalid values', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('dashboard', ['period' => 'invalid']))
        ->assertOk()
        ->assertSee('Bulan Ini');
});
