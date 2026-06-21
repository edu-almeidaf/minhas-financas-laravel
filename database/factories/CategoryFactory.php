<?php

namespace Database\Factories;

use App\Enums\CategoryType;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(CategoryType::cases());

        $names = [
            CategoryType::Income->value => ['Salário', 'Freelance', 'Investimentos', 'Rendimentos', 'Bônus'],
            CategoryType::Expense->value => ['Alimentação', 'Transporte', 'Moradia', 'Saúde', 'Lazer', 'Educação', 'Vestuário'],
        ];

        return [
            'name' => $this->faker->randomElement($names[$type->value]),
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
