<?php

namespace Tests\Feature\Transaction;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionValidationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user     = User::factory()->create();
        $this->category = Category::factory()->income()->create();
    }

    private function validData(): array
    {
        return [
            'description' => 'Teste de validação',
            'amount'      => '100.00',
            'date'        => '2026-06-21',
            'type'        => 'income',
            'category_id' => $this->category->id,
        ];
    }

    // ─── STORE ────────────────────────────────────────────────────────────────

    public function test_store_requires_description(): void
    {
        $this->actingAs($this->user)
            ->post(route('transactions.store'), array_merge($this->validData(), ['description' => '']))
            ->assertSessionHasErrors('description');
    }

    public function test_store_requires_amount(): void
    {
        $this->actingAs($this->user)
            ->post(route('transactions.store'), array_merge($this->validData(), ['amount' => '']))
            ->assertSessionHasErrors('amount');
    }

    public function test_store_requires_positive_amount(): void
    {
        $this->actingAs($this->user)
            ->post(route('transactions.store'), array_merge($this->validData(), ['amount' => '0']))
            ->assertSessionHasErrors('amount');
    }

    public function test_store_requires_numeric_amount(): void
    {
        $this->actingAs($this->user)
            ->post(route('transactions.store'), array_merge($this->validData(), ['amount' => 'abc']))
            ->assertSessionHasErrors('amount');
    }

    public function test_store_requires_date(): void
    {
        $this->actingAs($this->user)
            ->post(route('transactions.store'), array_merge($this->validData(), ['date' => '']))
            ->assertSessionHasErrors('date');
    }

    public function test_store_requires_valid_date(): void
    {
        $this->actingAs($this->user)
            ->post(route('transactions.store'), array_merge($this->validData(), ['date' => 'not-a-date']))
            ->assertSessionHasErrors('date');
    }

    public function test_store_requires_type(): void
    {
        $this->actingAs($this->user)
            ->post(route('transactions.store'), array_merge($this->validData(), ['type' => '']))
            ->assertSessionHasErrors('type');
    }

    public function test_store_requires_valid_type(): void
    {
        $this->actingAs($this->user)
            ->post(route('transactions.store'), array_merge($this->validData(), ['type' => 'invalid']))
            ->assertSessionHasErrors('type');
    }

    public function test_store_requires_category_id(): void
    {
        $this->actingAs($this->user)
            ->post(route('transactions.store'), array_merge($this->validData(), ['category_id' => '']))
            ->assertSessionHasErrors('category_id');
    }

    public function test_store_requires_existing_category(): void
    {
        $this->actingAs($this->user)
            ->post(route('transactions.store'), array_merge($this->validData(), ['category_id' => 99999]))
            ->assertSessionHasErrors('category_id');
    }

    // ─── UPDATE ───────────────────────────────────────────────────────────────

    public function test_update_also_validates_required_fields(): void
    {
        $transaction = Transaction::factory()->income()->for($this->user)->for($this->category)->create();

        $this->actingAs($this->user)
            ->put(route('transactions.update', $transaction), [
                'description' => '',
                'amount'      => '',
                'date'        => '',
                'type'        => '',
                'category_id' => '',
            ])
            ->assertSessionHasErrors(['description', 'amount', 'date', 'type', 'category_id']);
    }
}
