<?php

namespace Database\Factories;

use App\Enums\CategoryType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(CategoryType::cases());

        $descriptions = [
            CategoryType::Income->value => ['Salário mensal', 'Pagamento freelance', 'Dividendos', 'Bônus', 'Reembolso'],
            CategoryType::Expense->value => ['Supermercado', 'Conta de luz', 'Aluguel', 'Farmácia', 'Combustível', 'Restaurante'],
        ];

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory()->state(['type' => $type]),
            'description' => $this->faker->randomElement($descriptions[$type->value]),
            'amount' => $this->faker->randomFloat(2, 10, 5000),
            'date' => $this->faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'type' => $type,
        ];
    }

    public function income(): static
    {
        return $this->state(['type' => CategoryType::Income]);
    }

    public function expense(): static
    {
        return $this->state(['type' => CategoryType::Expense]);
    }
}
