<?php

namespace Tests\Feature;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertStatus(200);
    }

    public function test_dashboard_shows_income_for_current_month_only(): void
    {
        $user     = User::factory()->create();
        $category = Category::factory()->income()->create();

        Transaction::factory()->income()->for($user)->for($category)->create([
            'amount' => 1000.00,
            'date'   => now()->startOfMonth(),
        ]);

        Transaction::factory()->income()->for($user)->for($category)->create([
            'amount' => 500.00,
            'date'   => now()->subMonth(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $this->assertEquals(1000.00, (float) $response->viewData('incomeThisMonth'));
    }

    public function test_dashboard_shows_expense_for_current_month_only(): void
    {
        $user     = User::factory()->create();
        $category = Category::factory()->expense()->create();

        Transaction::factory()->expense()->for($user)->for($category)->create([
            'amount' => 300.00,
            'date'   => now()->startOfMonth(),
        ]);

        Transaction::factory()->expense()->for($user)->for($category)->create([
            'amount' => 200.00,
            'date'   => now()->subMonth(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $this->assertEquals(300.00, (float) $response->viewData('expenseThisMonth'));
    }

    public function test_dashboard_balance_accumulates_all_time(): void
    {
        $user            = User::factory()->create();
        $incomeCategory  = Category::factory()->income()->create();
        $expenseCategory = Category::factory()->expense()->create();

        Transaction::factory()->income()->for($user)->for($incomeCategory)->create([
            'amount' => 2000.00,
            'date'   => now()->subYear(),
        ]);

        Transaction::factory()->expense()->for($user)->for($expenseCategory)->create([
            'amount' => 500.00,
            'date'   => now(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $this->assertEquals(1500.00, (float) $response->viewData('balance'));
    }

    public function test_dashboard_only_shows_own_transactions(): void
    {
        $user     = User::factory()->create();
        $other    = User::factory()->create();
        $category = Category::factory()->income()->create();

        Transaction::factory()->income()->for($user)->for($category)->create([
            'amount' => 100.00,
            'date'   => now(),
        ]);

        Transaction::factory()->income()->for($other)->for($category)->create([
            'amount' => 9999.00,
            'date'   => now(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $this->assertEquals(100.00, (float) $response->viewData('incomeThisMonth'));
    }
}
