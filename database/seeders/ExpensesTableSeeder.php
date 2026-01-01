<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpensesTableSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the expenses table with dummy data.
     */
    public function run(): void
    {
        // Clear existing expenses
        Expense::truncate();

        $user = User::first();
        $categories = Category::all();
        $suppliers = Supplier::all();

        if ($categories->isEmpty() || $suppliers->isEmpty()) {
            $this->command->warn('No categories or suppliers found. Run their seeders first.');
            return;
        }

        $expense = [
            'reference_no' => 'EXP-001',
            'category_id' => $categories->first()->id,
            'account_id' => $suppliers->first()->id,
            'amount' => 5000,
            'description' => 'Office stationery and supplies',
            'recorded_by' => $user?->id ?? 1,
            'expense_date' => now(),
        ];

        Expense::create($expense);
        $this->command->info('1 expense has been seeded.');
    }
}
