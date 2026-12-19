<?php

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;

function makeUndoTransaction(User $user, string $description = 'Bayar listrik'): Transaction
{
    $category = Category::create([
        'user_id' => $user->id,
        'name' => 'Utilitas',
        'type' => 'expense',
    ]);

    return Transaction::create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'type' => 'expense',
        'amount' => 150000,
        'date' => now()->toDateString(),
        'description' => $description,
    ]);
}

test('deleting a transaction soft deletes it and flashes an undo action', function () {
    $user = User::factory()->create();
    $transaction = makeUndoTransaction($user);

    $response = $this->actingAs($user)->delete(route('transactions.destroy', $transaction));

    $response->assertRedirect(route('transactions.index'));
    $response->assertSessionHas('success', 'Transaksi berhasil dihapus');
    $response->assertSessionHas('undo_url', route('transactions.restore', $transaction->id));

    expect(Transaction::find($transaction->id))->toBeNull();
    expect(Transaction::withTrashed()->find($transaction->id)->trashed())->toBeTrue();

    $this->get(route('transactions.index'))
        ->assertOk()
        ->assertSee('Transaksi berhasil dihapus')
        ->assertSee('Batalkan')
        ->assertDontSee('Bayar listrik');
});

test('user can restore a soft deleted transaction', function () {
    $user = User::factory()->create();
    $transaction = makeUndoTransaction($user);

    $this->actingAs($user)->delete(route('transactions.destroy', $transaction));

    $response = $this->actingAs($user)->post(route('transactions.restore', $transaction->id));

    $response->assertRedirect(route('transactions.index'));
    $response->assertSessionHas('success', 'Transaksi berhasil dikembalikan');

    expect(Transaction::find($transaction->id)->trashed())->toBeFalse();

    $this->get(route('transactions.index'))
        ->assertOk()
        ->assertSee('Bayar listrik');
});

test('user cannot delete another user transaction', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $transaction = makeUndoTransaction($other);

    $this->actingAs($user)
        ->delete(route('transactions.destroy', $transaction))
        ->assertForbidden();

    expect(Transaction::find($transaction->id))->not->toBeNull();
});

test('user cannot restore another user transaction', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $transaction = makeUndoTransaction($other);
    $transaction->delete();

    $this->actingAs($user)
        ->post(route('transactions.restore', $transaction->id))
        ->assertForbidden();

    expect(Transaction::withTrashed()->find($transaction->id)->trashed())->toBeTrue();
});
