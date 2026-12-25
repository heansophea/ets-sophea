<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => Hash::make('admin123'),
        ]);

        $incomeCategories = [
            'ប្រាក់ខែ',
            'ប្រាក់បន្ថែម',
            'ការវិនិយោគ',
        ];

        $expenseCategories = [
            'អាហារ',
            'ការដឹកជញ្ជូន',
            'ទូរស័ព្ទ និងអ៊ីនធឺណិត',
            'សម្លៀកបំពាក់',
            'កម្សាន្ត',
            'សុខភាព',
            'ផ្សេងៗ',
        ];

        $categories = [];

        foreach ($incomeCategories as $name) {
            $categories[] = Category::create([
                'user_id' => $user->id,
                'name' => $name,
                'type' => 'income',
            ]);
        }

        foreach ($expenseCategories as $name) {
            $categories[] = Category::create([
                'user_id' => $user->id,
                'name' => $name,
                'type' => 'expense',
            ]);
        }

        $salary = collect($categories)->firstWhere('name', 'ប្រាក់ខែ');
        $food = collect($categories)->firstWhere('name', 'អាហារ');
        $transport = collect($categories)->firstWhere('name', 'ការដឹកជញ្ជូន');
        $phone = collect($categories)->firstWhere('name', 'ទូរស័ព្ទ និងអ៊ីនធឺណិត');
        $fun = collect($categories)->firstWhere('name', 'កម្សាន្ត');
        $bonus = collect($categories)->firstWhere('name', 'ប្រាក់បន្ថែម');

        $samples = [
            ['title' => 'ប្រាក់ខែខែនេះ', 'amount' => 500.00, 'type' => 'income', 'category_id' => $salary->id, 'date' => now()->startOfMonth()->toDateString()],
            ['title' => 'ប្រាក់ខែខែមុន', 'amount' => 500.00, 'type' => 'income', 'category_id' => $salary->id, 'date' => now()->subMonth()->startOfMonth()->toDateString()],
            ['title' => 'អាហារពេលព្រឹក', 'amount' => 5.50, 'type' => 'expense', 'category_id' => $food->id, 'date' => now()->subDays(1)->toDateString()],
            ['title' => 'អាហារពេលល្ងាច', 'amount' => 12.00, 'type' => 'expense', 'category_id' => $food->id, 'date' => now()->subDays(2)->toDateString()],
            ['title' => 'តាក់ស៊ី', 'amount' => 8.00, 'type' => 'expense', 'category_id' => $transport->id, 'date' => now()->subDays(3)->toDateString()],
            ['title' => 'ប្រេងឥន្ធនៈ', 'amount' => 25.00, 'type' => 'expense', 'category_id' => $transport->id, 'date' => now()->subDays(5)->toDateString()],
            ['title' => 'កញ្ចប់ទូរស័ព្ទ', 'amount' => 15.00, 'type' => 'expense', 'category_id' => $phone->id, 'date' => now()->subDays(7)->toDateString()],
            ['title' => 'មើលភាពយន្ត', 'amount' => 10.00, 'type' => 'expense', 'category_id' => $fun->id, 'date' => now()->subDays(4)->toDateString()],
            ['title' => 'ទិញកាហ្វេ', 'amount' => 3.50, 'type' => 'expense', 'category_id' => $food->id, 'date' => now()->toDateString()],
            ['title' => 'ប្រាក់បន្ថែមគម្រោង', 'amount' => 100.00, 'type' => 'income', 'category_id' => $bonus->id, 'date' => now()->subDays(10)->toDateString()],
        ];

        foreach ($samples as $item) {
            Transaction::create([
                'user_id' => $user->id,
                'category_id' => $item['category_id'],
                'title' => $item['title'],
                'amount' => $item['amount'],
                'type' => $item['type'],
                'description' => null,
                'transaction_date' => $item['date'],
            ]);
        }
    }
}
