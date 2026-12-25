<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExpenseApiTest extends TestCase
{
    public function test_expense_categories_returns_json(): void
    {
        DB::shouldReceive('select')
            ->once()
            ->andReturn([(object) ['category_id' => 3, 'category_name' => 'Utilities']]);

        $this->getJson('/api/expense-categories')
            ->assertOk()
            ->assertJsonFragment(['category_id' => 3, 'category_name' => 'Utilities']);
    }

    public function test_expense_create_uses_configured_user_id_not_request_user_id(): void
    {
        config(['app.env' => 'local', 'app.dev_user_id' => 17]);
        $bindings = [];

        DB::shouldReceive('select')
            ->once()
            ->andReturnUsing(function (string $sql, array $parameters) use (&$bindings): array {
                $bindings = $parameters;

                return [(object) ['expense_id' => 12, 'recorded_by' => 17, 'amount' => '125.00']];
            });

        $this->postJson('/api/expenses', [
            'category_id' => 3,
            'amount' => 125,
            'expense_date' => '2026-12-25',
            'description' => 'Stationery',
            'user_id' => 999,
        ])
            ->assertCreated()
            ->assertJson(['expense_id' => 12, 'recorded_by' => 17]);

        $this->assertSame(17, $bindings['user_id']);
    }

    public function test_expense_create_is_rejected_outside_local_environment(): void
    {
        config(['app.env' => 'production', 'app.dev_user_id' => 17]);
        DB::shouldReceive('select')->never();

        $this->postJson('/api/expenses', [
            'category_id' => 3,
            'amount' => 125,
            'expense_date' => '2026-12-25',
        ])
            ->assertForbidden()
            ->assertJson(['message' => 'Expense creation is available only in the local environment.']);
    }

    public function test_expense_create_requires_configured_dev_user_id(): void
    {
        config(['app.env' => 'local', 'app.dev_user_id' => null]);
        DB::shouldReceive('select')->never();

        $this->postJson('/api/expenses', [
            'category_id' => 3,
            'amount' => 125,
            'expense_date' => '2026-12-25',
        ])
            ->assertStatus(503)
            ->assertJson(['message' => 'DEV_USER_ID is not configured with a valid user ID.']);
    }

    public function test_expense_list_and_category_report_require_valid_date_ranges(): void
    {
        $this->getJson('/api/expenses?from_date=2026-12-20&to_date=2026-12-19')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('to_date');

        $bindings = [];
        DB::shouldReceive('select')
            ->twice()
            ->andReturnUsing(function (string $sql, array $parameters) use (&$bindings): array {
                $bindings[] = $parameters;

                return [];
            });

        $query = '?from_date=2026-12-01&to_date=2026-12-25';
        $this->getJson('/api/expenses'.$query)->assertOk();
        $this->getJson('/api/expenses/by-category'.$query)->assertOk();

        $this->assertSame([
            ['from_date' => '2026-12-01', 'to_date' => '2026-12-25'],
            ['from_date' => '2026-12-01', 'to_date' => '2026-12-25'],
        ], $bindings);
    }
}
