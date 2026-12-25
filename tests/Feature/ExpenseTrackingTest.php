<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'demo@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'demo@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_user_can_create_category(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/categories', [
            'name' => 'Food',
            'type' => 'expense',
        ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', [
            'user_id' => $user->id,
            'name' => 'Food',
            'type' => 'expense',
        ]);
    }

    public function test_category_name_must_be_unique_per_user_and_type(): void
    {
        $user = User::factory()->create();
        Category::create(['user_id' => $user->id, 'name' => 'Food', 'type' => 'expense']);

        $response = $this->actingAs($user)->post('/categories', [
            'name' => 'Food',
            'type' => 'expense',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_user_can_create_transaction(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Salary',
            'type' => 'income',
        ]);

        $response = $this->actingAs($user)->post('/transactions', [
            'title' => 'Monthly Salary',
            'amount' => 500,
            'type' => 'income',
            'category_id' => $category->id,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('transactions.index'));
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'title' => 'Monthly Salary',
            'amount' => 500,
        ]);
    }

    public function test_transaction_category_type_must_match(): void
    {
        $user = User::factory()->create();
        $expenseCategory = Category::create([
            'user_id' => $user->id,
            'name' => 'Food',
            'type' => 'expense',
        ]);

        $response = $this->actingAs($user)->post('/transactions', [
            'title' => 'Invalid',
            'amount' => 50,
            'type' => 'income',
            'category_id' => $expenseCategory->id,
            'transaction_date' => now()->toDateString(),
        ]);

        $response->assertSessionHasErrors('category_id');
    }

    public function test_user_cannot_access_other_users_transaction(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $category = Category::create(['user_id' => $user1->id, 'name' => 'Food', 'type' => 'expense']);
        $tx = Transaction::create([
            'user_id' => $user1->id,
            'category_id' => $category->id,
            'title' => 'Secret',
            'amount' => 10,
            'type' => 'expense',
            'transaction_date' => now()->toDateString(),
        ]);

        $this->actingAs($user2)->get(route('transactions.show', $tx))->assertForbidden();
        $this->actingAs($user2)->get(route('transactions.edit', $tx))->assertForbidden();
    }

    public function test_user_can_update_and_delete_own_transaction(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'Food', 'type' => 'expense']);
        $tx = Transaction::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Lunch',
            'amount' => 10,
            'type' => 'expense',
            'transaction_date' => now()->toDateString(),
        ]);

        $this->actingAs($user)->put(route('transactions.update', $tx), [
            'title' => 'Dinner',
            'amount' => 15,
            'type' => 'expense',
            'category_id' => $category->id,
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect(route('transactions.index'));

        $this->assertDatabaseHas('transactions', ['id' => $tx->id, 'title' => 'Dinner']);

        $this->actingAs($user)->delete(route('transactions.destroy', $tx))
            ->assertRedirect(route('transactions.index'));

        $this->assertDatabaseMissing('transactions', ['id' => $tx->id]);
    }

    public function test_dashboard_calculates_correctly(): void
    {
        $user = User::factory()->create();
        $incomeCat = Category::create(['user_id' => $user->id, 'name' => 'Salary', 'type' => 'income']);
        $expenseCat = Category::create(['user_id' => $user->id, 'name' => 'Food', 'type' => 'expense']);

        Transaction::create([
            'user_id' => $user->id,
            'category_id' => $incomeCat->id,
            'title' => 'Salary',
            'amount' => 500,
            'type' => 'income',
            'transaction_date' => now()->toDateString(),
        ]);
        Transaction::create([
            'user_id' => $user->id,
            'category_id' => $expenseCat->id,
            'title' => 'Food',
            'amount' => 50,
            'type' => 'expense',
            'transaction_date' => now()->toDateString(),
        ]);
        Transaction::create([
            'user_id' => $user->id,
            'category_id' => $expenseCat->id,
            'title' => 'Transport',
            'amount' => 20,
            'type' => 'expense',
            'transaction_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertOk();
        $response->assertViewHas('totalIncome', 500);
        $response->assertViewHas('totalExpense', 70);
        $response->assertViewHas('balance', 430);
        $response->assertViewHas('totalTransactions', 3);
    }

    public function test_cannot_delete_category_with_transactions(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'Food', 'type' => 'expense']);
        Transaction::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Lunch',
            'amount' => 10,
            'type' => 'expense',
            'transaction_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->delete(route('categories.destroy', $category));
        $response->assertRedirect();
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
