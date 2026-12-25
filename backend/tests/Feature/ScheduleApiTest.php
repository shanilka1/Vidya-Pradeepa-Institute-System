<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ScheduleApiTest extends TestCase
{
    public function test_timetable_returns_json(): void
    {
        DB::shouldReceive('select')
            ->once()
            ->andReturn([(object) ['schedule_id' => 6, 'day_of_week' => 'MONDAY', 'class_name' => 'Grade 7 Maths']]);

        $this->getJson('/api/timetable')
            ->assertOk()
            ->assertJsonFragment(['schedule_id' => 6, 'day_of_week' => 'MONDAY', 'class_name' => 'Grade 7 Maths']);
    }

    public function test_schedule_create_rejects_invalid_day_or_time_order(): void
    {
        $this->postJson('/api/schedules', [
            'class_id' => 1,
            'hall_id' => 1,
            'day' => 'FUNDAY',
            'start_time' => '11:00',
            'end_time' => '10:00',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['day', 'end_time']);
    }

    public function test_schedule_create_locks_checks_conflicts_and_inserts_in_transaction(): void
    {
        $operations = [];

        DB::shouldReceive('transaction')
            ->once()
            ->andReturnUsing(fn (callable $callback) => $callback());
        DB::shouldReceive('statement')
            ->once()
            ->ordered()
            ->andReturnUsing(function () use (&$operations): bool {
                $operations[] = 'lock';

                return true;
            });
        DB::shouldReceive('select')
            ->twice()
            ->ordered()
            ->andReturnUsing(function (string $sql) use (&$operations): array {
                $operations[] = str_contains($sql, 'cs.hall_id') ? 'hall_clash' : 'teacher_clash';

                return [];
            });
        DB::shouldReceive('select')
            ->once()
            ->ordered()
            ->andReturnUsing(function () use (&$operations): array {
                $operations[] = 'schedule_create';

                return [(object) ['schedule_id' => 9, 'day_of_week' => 'MONDAY']];
            });

        $this->postJson('/api/schedules', [
            'class_id' => 1,
            'hall_id' => 2,
            'day' => 'MONDAY',
            'start_time' => '10:00',
            'end_time' => '11:00',
        ])
            ->assertCreated()
            ->assertJson(['schedule_id' => 9, 'day_of_week' => 'MONDAY']);

        $this->assertSame(['lock', 'hall_clash', 'teacher_clash', 'schedule_create'], $operations);
    }

    public function test_schedule_create_returns_both_conflict_result_sets_without_inserting(): void
    {
        DB::shouldReceive('transaction')
            ->once()
            ->andReturnUsing(fn (callable $callback) => $callback());
        DB::shouldReceive('statement')->once()->andReturn(true);
        DB::shouldReceive('select')
            ->twice()
            ->andReturn(
                [(object) ['schedule_id' => 7, 'class_name' => 'Grade 8 Maths']],
                [(object) ['schedule_id' => 8, 'class_name' => 'Grade 9 Science']],
            );

        $this->postJson('/api/schedules', [
            'class_id' => 1,
            'hall_id' => 2,
            'day' => 'MONDAY',
            'start_time' => '10:00',
            'end_time' => '11:00',
        ])
            ->assertConflict()
            ->assertJson([
                'hall_clash' => [['schedule_id' => 7, 'class_name' => 'Grade 8 Maths']],
                'teacher_clash' => [['schedule_id' => 8, 'class_name' => 'Grade 9 Science']],
            ]);
    }

    public function test_schedule_delete_returns_not_found_for_unknown_id(): void
    {
        DB::shouldReceive('delete')->once()->andReturn(0);

        $this->deleteJson('/api/schedules/999')
            ->assertNotFound()
            ->assertJson(['message' => 'Schedule not found.']);
    }
}
