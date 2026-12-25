<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReportApiTest extends TestCase
{
    public function test_dashboard_counts_returns_json_from_named_query(): void
    {
        DB::shouldReceive('select')
            ->once()
            ->andReturn([(object) [
                'students' => 120,
                'teachers' => 8,
                'classes' => 15,
                'today_collection' => '12500.00',
            ]]);

        $this->getJson('/api/reports/dashboard-counts')
            ->assertOk()
            ->assertJson([
                'students' => 120,
                'teachers' => 8,
                'classes' => 15,
                'today_collection' => '12500.00',
            ]);
    }

    public function test_monthly_profit_returns_json_from_named_query(): void
    {
        DB::shouldReceive('select')
            ->once()
            ->andReturn([
                (object) [
                    'month' => '2026-12-01',
                    'commission' => '25000.00',
                    'expenses' => '8000.00',
                    'profit' => '17000.00',
                ],
            ]);

        $this->getJson('/api/reports/monthly-profit')
            ->assertOk()
            ->assertJsonFragment([
                'month' => '2026-12-01',
                'commission' => '25000.00',
                'expenses' => '8000.00',
                'profit' => '17000.00',
            ]);
    }
}
