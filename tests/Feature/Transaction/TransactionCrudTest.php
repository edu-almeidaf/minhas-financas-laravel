<?php

namespace Tests\Feature\Transaction;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validData(int $categoryId): array
    {
        return [
            'description' => 'Salário mensal',
            'amount'      => '3500.00',
            'date'        => '2026-06-01',
            'type'        => 'income',
            'category_id' => $categoryId,
        ];
    }

    // ─── INDEX ────────────────────────────────────────────────────────────────

    public function test_guest_is_redirected_from_transaction_index(): void
    {
        $this->get(route('transactions.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_view_transaction_list(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('transactions.index'))
            ->assertStatus(200);
    }

    public function test_user_only_sees_own_transactions_in_list(): void
    {
        $user     = User::factory()->create();
        $other    = User::factory()->create();
        $category = Category::factory()->income()->create();

        Transaction::factory()->income()->for($user)->for($category)->create(['description' => 'Minha transação']);
        Transaction::factory()->income()->for($other)->for($category)->create(['description' => 'Transação alheia']);

        $this->actingAs($user)
            ->get(route('transactions.index'))
            ->assertSee('Minha transação')
            ->assertDontSee('Transação alheia');
    }

    // ─── CREATE ───────────────────────────────────────────────────────────────

    public function test_guest_is_redirected_from_create_form(): void
    {
        $this->get(route('transactions.create'))->assertRedirect(route('login'));
    }

    public function test_user_can_view_create_form(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('transactions.create'))
            ->assertStatus(200);
    }

    // ─── STORE ────────────────────────────────────────────────────────────────

    public function test_guest_cannot_store_transaction(): void
    {
        $category = Category::factory()->income()->create();

        $this->post(route('transactions.store'), $this->validData($category->id))
            ->assertRedirect(route('login'));
    }

    public function test_user_can_store_transaction(): void
    {
        $user     = User::factory()->create();
        $category = Category::factory()->income()->create();

        $this->actingAs($user)
            ->post(route('transactions.store'), $this->validData($category->id))
            ->assertRedirect(route('transactions.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('transactions', [
            'user_id'     => $user->id,
            'description' => 'Salário mensal',
            'amount'      => 3500.00,
        ]);
    }

    public function test_store_associates_transaction_with_authenticated_user(): void
    {
        $user     = User::factory()->create();
        $other    = User::factory()->create();
        $category = Category::factory()->income()->create();

        $this->actingAs($user)->post(route('transactions.store'), $this->validData($category->id));

        $this->assertDatabaseHas('transactions', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('transactions', ['user_id' => $other->id]);
    }

    // ─── EDIT ─────────────────────────────────────────────────────────────────

    public function test_guest_is_redirected_from_edit_form(): void
    {
        $category    = Category::factory()->income()->create();
        $transaction = Transaction::factory()->income()->for(User::factory())->for($category)->create();

        $this->get(route('transactions.edit', $transaction))->assertRedirect(route('login'));
    }

    public function test_user_can_view_edit_form(): void
    {
        $user        = User::factory()->create();
        $category    = Category::factory()->income()->create();
        $transaction = Transaction::factory()->income()->for($user)->for($category)->create();

        $this->actingAs($user)
            ->get(route('transactions.edit', $transaction))
            ->assertStatus(200);
    }

    // ─── UPDATE ───────────────────────────────────────────────────────────────

    public function test_guest_cannot_update_transaction(): void
    {
        $category    = Category::factory()->income()->create();
        $transaction = Transaction::factory()->income()->for(User::factory())->for($category)->create();

        $this->put(route('transactions.update', $transaction), $this->validData($category->id))
            ->assertRedirect(route('login'));
    }

    public function test_user_can_update_transaction(): void
    {
        $user        = User::factory()->create();
        $category    = Category::factory()->income()->create();
        $transaction = Transaction::factory()->income()->for($user)->for($category)->create();

        $this->actingAs($user)
            ->put(route('transactions.update', $transaction), array_merge(
                $this->validData($category->id),
                ['description' => 'Descrição atualizada']
            ))
            ->assertRedirect(route('transactions.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('transactions', [
            'id'          => $transaction->id,
            'description' => 'Descrição atualizada',
        ]);
    }

    // ─── DESTROY ──────────────────────────────────────────────────────────────

    public function test_guest_cannot_destroy_transaction(): void
    {
        $category    = Category::factory()->income()->create();
        $transaction = Transaction::factory()->income()->for(User::factory())->for($category)->create();

        $this->delete(route('transactions.destroy', $transaction))
            ->assertRedirect(route('login'));
    }

    public function test_user_can_delete_transaction(): void
    {
        $user        = User::factory()->create();
        $category    = Category::factory()->income()->create();
        $transaction = Transaction::factory()->income()->for($user)->for($category)->create();

        $this->actingAs($user)
            ->delete(route('transactions.destroy', $transaction))
            ->assertRedirect(route('transactions.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
    }
}
