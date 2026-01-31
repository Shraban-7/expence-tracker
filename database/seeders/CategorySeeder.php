<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Advertising & Marketing', 'type' => Category::TYPE_EXPENSE],
            ['name' => 'Domain Bill', 'type' => Category::TYPE_EXPENSE],
            ['name' => 'Insurance', 'type' => Category::TYPE_EXPENSE],
            ['name' => 'Maintenance', 'type' => Category::TYPE_EXPENSE],
            ['name' => 'Rent', 'type' => Category::TYPE_EXPENSE],
            ['name' => 'Payroll', 'type' => Category::TYPE_EXPENSE],
            ['name' => 'Server Bill', 'type' => Category::TYPE_EXPENSE],
            ['name' => 'Supplies & Stationery', 'type' => Category::TYPE_EXPENSE],
            ['name' => 'Taxes', 'type' => Category::TYPE_EXPENSE],
            ['name' => 'Travel & Transport', 'type' => Category::TYPE_EXPENSE],
            ['name' => 'Utilities', 'type' => Category::TYPE_EXPENSE],
            ['name' => 'Miscellaneous', 'type' => Category::TYPE_EXPENSE],

            ['name' => 'Asset Sale', 'type' => Category::TYPE_INCOME],
            ['name' => 'Interest Income', 'type' => Category::TYPE_INCOME],
            ['name' => 'Investment Return', 'type' => Category::TYPE_INCOME],
            ['name' => 'Other Income', 'type' => Category::TYPE_INCOME],
            ['name' => 'Project Income', 'type' => Category::TYPE_INCOME],
            ['name' => 'Rental Income', 'type' => Category::TYPE_INCOME],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate($category);
        }
    }
}
