<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubjectController extends Controller
{
    public function index(): JsonResponse
    {
        // Query: subjects_list
        $subjects = DB::select(
            'SELECT subject_id, subject_name FROM subjects ORDER BY subject_name'
        );

        return response()->json($subjects);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subject_name' => ['required', 'string', 'max:100'],
        ]);

        try {
            // Query: subject_create
            $subjects = DB::select(
                'INSERT INTO subjects (subject_name) VALUES (:subject_name) RETURNING *',
                ['subject_name' => $validated['subject_name']],
            );
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23505') {
                return response()->json(['message' => 'A subject with this name already exists.'], 409);
            }

            throw $exception;
        }

        return response()->json($subjects[0], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'subject_name' => ['required', 'string', 'max:100'],
        ]);

        try {
            // Query: subject_update
            $subjects = DB::select(
                'UPDATE subjects SET subject_name = :subject_name WHERE subject_id = :subject_id RETURNING *',
                [
                    'subject_name' => $validated['subject_name'],
                    'subject_id' => $id,
                ],
            );
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23505') {
                return response()->json(['message' => 'A subject with this name already exists.'], 409);
            }

            throw $exception;
        }

        if ($subjects === []) {
            return response()->json(['message' => 'Subject not found.'], 404);
        }

        return response()->json($subjects[0]);
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            // Query: subject_delete
            $deleted = DB::delete(
                'DELETE FROM subjects WHERE subject_id = :subject_id',
                ['subject_id' => $id],
            );
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23503') {
                return response()->json(['message' => 'This subject is still used by a class.'], 409);
            }

            throw $exception;
        }

        if ($deleted === 0) {
            return response()->json(['message' => 'Subject not found.'], 404);
        }

        return response()->json(['message' => 'Subject deleted.']);
    }
}
