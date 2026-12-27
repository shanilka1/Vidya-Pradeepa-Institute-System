<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use PDOException;
use Tests\TestCase;

class SubjectHallApiTest extends TestCase
{
    public function test_subjects_and_halls_can_be_listed_as_json(): void
    {
        DB::shouldReceive('select')->twice()->andReturn(
            [(object) ['subject_id' => 3, 'subject_name' => 'Mathematics']],
            [(object) ['hall_id' => 2, 'hall_name' => 'Main Hall', 'capacity' => 40]],
        );

        $this->getJson('/api/subjects')
            ->assertOk()
            ->assertJsonFragment(['subject_id' => 3, 'subject_name' => 'Mathematics']);

        $this->getJson('/api/halls')
            ->assertOk()
            ->assertJsonFragment(['hall_id' => 2, 'hall_name' => 'Main Hall', 'capacity' => 40]);
    }

    public function test_subject_create_returns_created_json(): void
    {
        DB::shouldReceive('select')
            ->once()
            ->andReturn([(object) ['subject_id' => 3, 'subject_name' => 'Mathematics']]);

        $this->postJson('/api/subjects', ['subject_name' => 'Mathematics'])
            ->assertCreated()
            ->assertJson(['subject_id' => 3, 'subject_name' => 'Mathematics']);
    }

    public function test_subject_create_rejects_invalid_input_with_json_422(): void
    {
        $this->postJson('/api/subjects', ['subject_name' => str_repeat('x', 101)])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('subject_name');
    }

    public function test_duplicate_subject_name_returns_conflict(): void
    {
        DB::shouldReceive('select')->once()->andThrow($this->queryException('23505'));

        $this->postJson('/api/subjects', ['subject_name' => 'Mathematics'])
            ->assertConflict()
            ->assertJson(['message' => 'A subject with this name already exists.']);
    }

    public function test_subject_update_returns_not_found_for_unknown_id(): void
    {
        DB::shouldReceive('select')->once()->andReturn([]);

        $this->putJson('/api/subjects/999', ['subject_name' => 'Mathematics'])
            ->assertNotFound()
            ->assertJson(['message' => 'Subject not found.']);
    }

    public function test_duplicate_subject_name_on_update_returns_conflict(): void
    {
        DB::shouldReceive('select')->once()->andThrow($this->queryException('23505'));

        $this->putJson('/api/subjects/3', ['subject_name' => 'Mathematics'])
            ->assertConflict()
            ->assertJson(['message' => 'A subject with this name already exists.']);
    }

    public function test_subject_delete_returns_conflict_when_used_by_a_class(): void
    {
        DB::shouldReceive('delete')->once()->andThrow($this->queryException('23503'));

        $this->deleteJson('/api/subjects/3')
            ->assertConflict()
            ->assertJson(['message' => 'This subject is still used by a class.']);
    }

    public function test_subject_delete_returns_not_found_for_unknown_id(): void
    {
        DB::shouldReceive('delete')->once()->andReturn(0);

        $this->deleteJson('/api/subjects/999')
            ->assertNotFound()
            ->assertJson(['message' => 'Subject not found.']);
    }

    public function test_hall_create_validates_input_and_returns_created_json(): void
    {
        $this->postJson('/api/halls', ['hall_name' => 'Main Hall', 'capacity' => 0])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('capacity');

        DB::shouldReceive('select')
            ->once()
            ->andReturn([(object) ['hall_id' => 2, 'hall_name' => 'Main Hall', 'capacity' => 40]]);

        $this->postJson('/api/halls', ['hall_name' => 'Main Hall', 'capacity' => 40])
            ->assertCreated()
            ->assertJson(['hall_id' => 2, 'hall_name' => 'Main Hall', 'capacity' => 40]);
    }

    public function test_duplicate_hall_name_returns_conflict(): void
    {
        DB::shouldReceive('select')->once()->andThrow($this->queryException('23505'));

        $this->postJson('/api/halls', ['hall_name' => 'Main Hall', 'capacity' => 40])
            ->assertConflict()
            ->assertJson(['message' => 'A hall with this name already exists.']);
    }

    private function queryException(string $sqlState): QueryException
    {
        $previous = new PDOException('Database constraint violation');
        $previous->errorInfo = [$sqlState, 0, 'Database constraint violation'];

        return new QueryException('pgsql', 'query', [], $previous);
    }
}
