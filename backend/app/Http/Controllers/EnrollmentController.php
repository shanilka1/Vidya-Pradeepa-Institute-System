<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'integer', 'min:1'],
            'class_id' => ['required', 'integer', 'min:1'],
            'discount' => ['sometimes', 'numeric', 'between:0,100'],
        ]);

        try {
            // Query: enroll
            $enrollments = DB::select(
                "INSERT INTO enrollments (student_id, class_id, discount_percent)
                SELECT :student_id, class_id, :discount FROM classes
                WHERE class_id = :class_id AND status = 'ACTIVE' FOR SHARE
                ON CONFLICT (student_id, class_id)
                DO UPDATE SET status = 'ACTIVE', discount_percent = EXCLUDED.discount_percent
                WHERE enrollments.status <> 'ACTIVE'
                RETURNING *",
                [
                    'student_id' => $validated['student_id'],
                    'class_id' => $validated['class_id'],
                    'discount' => $validated['discount'] ?? 0,
                ],
            );
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23503') {
                return response()->json(['message' => 'The selected student or class does not exist.'], 422);
            }

            throw $exception;
        }

        if ($enrollments === []) {
            // Query: enroll_class_status
            $classes = DB::select(
                'SELECT status FROM classes WHERE class_id = :class_id',
                ['class_id' => $validated['class_id']],
            );

            if ($classes === [] || $classes[0]->status !== 'ACTIVE') {
                return response()->json(['message' => 'The selected class is inactive or does not exist.'], 422);
            }

            return response()->json(['message' => 'already enrolled'], 409);
        }

        return response()->json($enrollments[0], 201);
    }

    public function drop(int $id): JsonResponse
    {
        // Query: enrollment_drop
        $updated = DB::update(
            "UPDATE enrollments SET status = 'DROPPED' WHERE enrollment_id = :enrollment_id",
            ['enrollment_id' => $id],
        );

        if ($updated === 0) {
            return response()->json(['message' => 'Enrollment not found.'], 404);
        }

        return response()->json(['message' => 'Enrollment dropped.']);
    }

    public function roster(int $classId): JsonResponse
    {
        // Query: class_roster
        $enrollments = DB::select(
            "SELECT e.enrollment_id, st.student_code, st.full_name, e.enrolled_date, e.discount_percent
            FROM enrollments e
            JOIN students st ON st.student_id = e.student_id
            WHERE e.class_id = :class_id AND e.status = 'ACTIVE'
            ORDER BY st.full_name",
            ['class_id' => $classId],
        );

        return response()->json($enrollments);
    }

    public function popular(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'min_students' => ['required', 'integer', 'min:1'],
        ]);

        // Query: popular_classes
        $classes = DB::select(
            "SELECT c.class_name, COUNT(*) AS students
            FROM enrollments e
            JOIN classes c ON c.class_id = e.class_id
            WHERE e.status = 'ACTIVE'
            GROUP BY c.class_id, c.class_name
            HAVING COUNT(*) >= :min_students
            ORDER BY students DESC",
            ['min_students' => $validated['min_students']],
        );

        return response()->json($classes);
    }
}
