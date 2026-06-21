<?php

namespace Database\Seeders;

use App\Enums\CategoryType;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Receitas
            ['name' => 'Salário',          'type' => CategoryType::Income],
            ['name' => 'Freelance',        'type' => CategoryType::Income],
            ['name' => 'Investimentos',    'type' => CategoryType::Income],
            ['name' => 'Outras receitas',  'type' => CategoryType::Income],

            // Despesas
            ['name' => 'Alimentação',      'type' => CategoryType::Expense],
            ['name' => 'Transporte',       'type' => CategoryType::Expense],
            ['name' => 'Moradia',          'type' => CategoryType::Expense],
            ['name' => 'Saúde',            'type' => CategoryType::Expense],
            ['name' => 'Educação',         'type' => CategoryType::Expense],
            ['name' => 'Lazer',            'type' => CategoryType::Expense],
            ['name' => 'Vestuário',        'type' => CategoryType::Expense],
            ['name' => 'Outras despesas',  'type' => CategoryType::Expense],
        ];

        foreach ($categories as $data) {
            Category::firstOrCreate(
                ['name' => $data['name']],
                ['type' => $data['type']]
            );
        }
    }
}
