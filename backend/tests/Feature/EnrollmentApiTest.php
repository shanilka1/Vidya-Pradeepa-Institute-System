<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use PDOException;
use Tests\TestCase;

class EnrollmentApiTest extends TestCase
{
    public function test_enroll_defaults_discount_and_returns_created_enrollment(): void
    {
        $bindings = [];
        DB::shouldReceive('select')
            ->once()
            ->andReturnUsing(function (string $sql, array $parameters) use (&$bindings): array {
                $bindings = $parameters;

                return [(object) ['enrollment_id' => 5, 'student_id' => 8, 'class_id' => 2, 'discount_percent' => 0]];
            });

        $this->postJson('/api/enrollments', ['student_id' => 8, 'class_id' => 2])
            ->assertCreated()
            ->assertJson(['enrollment_id' => 5, 'student_id' => 8, 'discount_percent' => 0]);

        $this->assertSame(0, $bindings['discount']);
    }

    public function test_enroll_returns_conflict_when_upsert_returns_no_row(): void
    {
        DB::shouldReceive('select')
            ->twice()
            ->andReturn([], [(object) ['status' => 'ACTIVE']]);

        $this->postJson('/api/enrollments', [
            'student_id' => 8,
            'class_id' => 2,
            'discount' => 0,
        ])
            ->assertConflict()
            ->assertJson(['message' => 'already enrolled']);
    }

    public function test_enroll_returns_unprocessable_for_inactive_class(): void
    {
        DB::shouldReceive('select')
            ->twice()
            ->andReturn([], [(object) ['status' => 'INACTIVE']]);

        $this->postJson('/api/enrollments', ['student_id' => 8, 'class_id' => 2])
            ->assertUnprocessable()
            ->assertJson(['message' => 'The selected class is inactive or does not exist.']);
    }

    public function test_enroll_validates_discount_range(): void
    {
        $this->postJson('/api/enrollments', [
            'student_id' => 8,
            'class_id' => 2,
            'discount' => 101,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('discount');
    }

    public function test_enrollment_drop_updates_status_and_returns_not_found_when_missing(): void
    {
        DB::shouldReceive('update')->twice()->andReturn(1, 0);

        $this->patchJson('/api/enrollments/5/drop')
            ->assertOk()
            ->assertJson(['message' => 'Enrollment dropped.']);

        $this->patchJson('/api/enrollments/999/drop')
            ->assertNotFound()
            ->assertJson(['message' => 'Enrollment not found.']);
    }

    public function test_class_roster_returns_json(): void
    {
        DB::shouldReceive('select')
            ->once()
            ->andReturn([(object) ['enrollment_id' => 5, 'student_code' => 'ST-008', 'full_name' => 'Student Name']]);

        $this->getJson('/api/classes/2/roster')
            ->assertOk()
            ->assertJsonFragment(['enrollment_id' => 5, 'student_code' => 'ST-008', 'full_name' => 'Student Name']);
    }

    public function test_popular_classes_requires_minimum_and_returns_json(): void
    {
        $this->getJson('/api/classes/popular')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('min_students');

        DB::shouldReceive('select')
            ->once()
            ->andReturn([(object) ['class_name' => 'Grade 7 Maths', 'students' => 12]]);

        $this->getJson('/api/classes/popular?min_students=10')
            ->assertOk()
            ->assertJsonFragment(['class_name' => 'Grade 7 Maths', 'students' => 12]);
    }

    public function test_enroll_maps_missing_student_or_class_to_validation_response(): void
    {
        $previous = new PDOException('Foreign key constraint violation');
        $previous->errorInfo = ['23503', 0, 'Foreign key constraint violation'];
        $exception = new QueryException('pgsql', 'query', [], $previous);
        DB::shouldReceive('select')->once()->andThrow($exception);

        $this->postJson('/api/enrollments', ['student_id' => 8, 'class_id' => 2])
            ->assertUnprocessable()
            ->assertJson(['message' => 'The selected student or class does not exist.']);
    }
}
