<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClassController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['sometimes', 'in:ACTIVE,INACTIVE,ALL'],
        ]);

        // Query: classes_list
        $classes = DB::select(
            "SELECT c.class_id, c.class_name, c.grade, s.subject_name, t.full_name AS teacher,
                   c.monthly_fee, c.admission_fee, c.status,
                   COUNT(e.enrollment_id) AS students
            FROM classes c
            JOIN subjects s ON s.subject_id = c.subject_id
            JOIN teachers t ON t.teacher_id = c.teacher_id
            LEFT JOIN enrollments e ON e.class_id = c.class_id AND e.status = 'ACTIVE'
            WHERE :status IN ('ALL', c.status)
            GROUP BY c.class_id, s.subject_name, t.full_name
            ORDER BY c.class_name",
            ['status' => $validated['status'] ?? 'ACTIVE'],
        );

        return response()->json($classes);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'integer', 'min:1'],
            'teacher_id' => ['required', 'integer', 'min:1'],
            'class_name' => ['required', 'string', 'max:100'],
            'grade' => ['nullable', 'string', 'max:20'],
            'monthly_fee' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'admission_fee' => ['sometimes', 'numeric', 'min:0', 'max:99999999.99'],
        ]);

        try {
            // Query: class_create
            $classes = DB::select(
                'INSERT INTO classes (subject_id, teacher_id, class_name, grade, monthly_fee, admission_fee)
                VALUES (:subject_id, :teacher_id, :class_name, :grade, :monthly_fee, :admission_fee)
                RETURNING *',
                [
                    'subject_id' => $validated['subject_id'],
                    'teacher_id' => $validated['teacher_id'],
                    'class_name' => $validated['class_name'],
                    'grade' => $validated['grade'] ?? null,
                    'monthly_fee' => $validated['monthly_fee'],
                    'admission_fee' => $validated['admission_fee'] ?? 0,
                ],
            );
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23503') {
                return response()->json(['message' => 'The selected subject or teacher does not exist.'], 422);
            }

            throw $exception;
        }

        return response()->json($classes[0], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'integer', 'min:1'],
            'class_name' => ['required', 'string', 'max:100'],
            'grade' => ['nullable', 'string', 'max:20'],
            'monthly_fee' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'admission_fee' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ]);

        try {
            // Query: class_update
            $classes = DB::select(
                'UPDATE classes SET class_name = :class_name, grade = :grade, teacher_id = :teacher_id,
                       monthly_fee = :monthly_fee, admission_fee = :admission_fee
                WHERE class_id = :class_id RETURNING *',
                [
                    'class_name' => $validated['class_name'],
                    'grade' => $validated['grade'] ?? null,
                    'teacher_id' => $validated['teacher_id'],
                    'monthly_fee' => $validated['monthly_fee'],
                    'admission_fee' => $validated['admission_fee'],
                    'class_id' => $id,
                ],
            );
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23503') {
                return response()->json(['message' => 'The selected teacher does not exist.'], 422);
            }

            throw $exception;
        }

        if ($classes === []) {
            return response()->json(['message' => 'Class not found.'], 404);
        }

        return response()->json($classes[0]);
    }

    public function deactivate(int $id): JsonResponse
    {
        // Query: class_deactivate
        $updated = DB::update(
            "UPDATE classes SET status = 'INACTIVE' WHERE class_id = :class_id",
            ['class_id' => $id],
        );

        if ($updated === 0) {
            return response()->json(['message' => 'Class not found.'], 404);
        }

        return response()->json(['message' => 'Class deactivated.']);
    }
}
