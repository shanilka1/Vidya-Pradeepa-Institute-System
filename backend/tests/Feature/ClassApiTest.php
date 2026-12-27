<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use PDOException;
use Tests\TestCase;

class ClassApiTest extends TestCase
{
    public function test_classes_list_returns_json(): void
    {
        $bindings = [];
        DB::shouldReceive('select')
            ->once()
            ->andReturnUsing(function (string $sql, array $parameters) use (&$bindings): array {
                $bindings = $parameters;

                return [(object) ['class_id' => 1, 'class_name' => 'Grade 7 Maths', 'students' => 12]];
            });

        $this->getJson('/api/classes')
            ->assertOk()
            ->assertJsonFragment(['class_id' => 1, 'class_name' => 'Grade 7 Maths', 'students' => 12]);

        $this->assertSame(['status' => 'ACTIVE'], $bindings);
    }

    public function test_classes_list_accepts_inactive_and_all_status_filters(): void
    {
        DB::shouldReceive('select')
            ->twice()
            ->andReturn([]);

        $this->getJson('/api/classes?status=INACTIVE')->assertOk();
        $this->getJson('/api/classes?status=ALL')->assertOk();
    }

    public function test_classes_list_rejects_unknown_status_filter(): void
    {
        $this->getJson('/api/classes?status=PAUSED')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('status');
    }

    public function test_class_create_validates_fields_and_returns_created_json(): void
    {
        $this->postJson('/api/classes', ['class_name' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['subject_id', 'teacher_id', 'class_name', 'monthly_fee']);

        DB::shouldReceive('select')
            ->once()
            ->andReturn([(object) ['class_id' => 4, 'class_name' => 'Grade 7 Maths', 'status' => 'ACTIVE']]);

        $this->postJson('/api/classes', [
            'subject_id' => 2,
            'teacher_id' => 3,
            'class_name' => 'Grade 7 Maths',
            'grade' => '7',
            'monthly_fee' => 2500,
        ])
            ->assertCreated()
            ->assertJson(['class_id' => 4, 'class_name' => 'Grade 7 Maths', 'status' => 'ACTIVE']);
    }

    public function test_class_create_maps_missing_subject_or_teacher_to_422(): void
    {
        DB::shouldReceive('select')->once()->andThrow($this->queryException('23503'));

        $this->postJson('/api/classes', [
            'subject_id' => 2,
            'teacher_id' => 3,
            'class_name' => 'Grade 7 Maths',
            'monthly_fee' => 2500,
        ])
            ->assertUnprocessable()
            ->assertJson(['message' => 'The selected subject or teacher does not exist.']);
    }

    public function test_class_update_returns_not_found_for_unknown_id(): void
    {
        DB::shouldReceive('select')->once()->andReturn([]);

        $this->putJson('/api/classes/999', [
            'teacher_id' => 3,
            'class_name' => 'Grade 7 Maths',
            'monthly_fee' => 2500,
            'admission_fee' => 0,
        ])
            ->assertNotFound()
            ->assertJson(['message' => 'Class not found.']);
    }

    public function test_class_update_returns_updated_json(): void
    {
        DB::shouldReceive('select')
            ->once()
            ->andReturn([(object) ['class_id' => 4, 'class_name' => 'Grade 7 Science', 'monthly_fee' => '2800.00']]);

        $this->putJson('/api/classes/4', [
            'teacher_id' => 3,
            'class_name' => 'Grade 7 Science',
            'grade' => '7',
            'monthly_fee' => 2800,
            'admission_fee' => 0,
        ])
            ->assertOk()
            ->assertJson(['class_id' => 4, 'class_name' => 'Grade 7 Science', 'monthly_fee' => '2800.00']);
    }

    public function test_class_update_maps_missing_teacher_to_422(): void
    {
        DB::shouldReceive('select')->once()->andThrow($this->queryException('23503'));

        $this->putJson('/api/classes/4', [
            'teacher_id' => 999,
            'class_name' => 'Grade 7 Science',
            'monthly_fee' => 2800,
            'admission_fee' => 0,
        ])
            ->assertUnprocessable()
            ->assertJson(['message' => 'The selected teacher does not exist.']);
    }

    public function test_class_deactivate_returns_json_and_not_found(): void
    {
        DB::shouldReceive('update')->once()->andReturn(1);

        $this->patchJson('/api/classes/4/deactivate')
            ->assertOk()
            ->assertJson(['message' => 'Class deactivated.']);

        DB::shouldReceive('update')->once()->andReturn(0);

        $this->patchJson('/api/classes/999/deactivate')
            ->assertNotFound()
            ->assertJson(['message' => 'Class not found.']);
    }

    private function queryException(string $sqlState): QueryException
    {
        $previous = new PDOException('Foreign key constraint violation');
        $previous->errorInfo = [$sqlState, 0, 'Foreign key constraint violation'];

        return new QueryException('pgsql', 'query', [], $previous);
    }
}
