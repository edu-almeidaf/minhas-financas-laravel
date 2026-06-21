<?php

namespace Tests\Feature\Transaction;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionPolicyTest extends TestCase
{
    use RefreshDatabase;

    private function validData(int $categoryId): array
    {
        return [
            'description' => 'Tentativa de acesso',
            'amount'      => '100.00',
            'date'        => '2026-06-01',
            'type'        => 'income',
            'category_id' => $categoryId,
        ];
    }

    public function test_user_cannot_view_edit_form_of_another_users_transaction(): void
    {
        $owner    = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->income()->create();

        $transaction = Transaction::factory()->income()->for($owner)->for($category)->create();

        $this->actingAs($intruder)
            ->get(route('transactions.edit', $transaction))
            ->assertStatus(403);
    }

    public function test_user_cannot_update_another_users_transaction(): void
    {
        $owner    = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->income()->create();

        $transaction = Transaction::factory()->income()->for($owner)->for($category)->create();

        $this->actingAs($intruder)
            ->put(route('transactions.update', $transaction), $this->validData($category->id))
            ->assertStatus(403);

        $this->assertDatabaseMissing('transactions', [
            'id'          => $transaction->id,
            'description' => 'Tentativa de acesso',
        ]);
    }

    public function test_user_cannot_delete_another_users_transaction(): void
    {
        $owner    = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->income()->create();

        $transaction = Transaction::factory()->income()->for($owner)->for($category)->create();

        $this->actingAs($intruder)
            ->delete(route('transactions.destroy', $transaction))
            ->assertStatus(403);

        $this->assertDatabaseHas('transactions', ['id' => $transaction->id]);
    }
}
