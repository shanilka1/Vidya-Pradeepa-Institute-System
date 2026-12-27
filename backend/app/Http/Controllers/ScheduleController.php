<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function timetable(): JsonResponse
    {
        // Query: timetable
        $timetable = DB::select(
            "SELECT cs.schedule_id, cs.day_of_week, cs.start_time, cs.end_time,
                   h.hall_name, c.class_name, t.full_name AS teacher
            FROM class_schedules cs
            JOIN classes c ON c.class_id = cs.class_id
            JOIN halls h ON h.hall_id = cs.hall_id
            JOIN teachers t ON t.teacher_id = c.teacher_id
            WHERE c.status = 'ACTIVE'
            ORDER BY array_position(ARRAY['MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY','SUNDAY']::varchar[], cs.day_of_week),
                     cs.start_time"
        );

        return response()->json($timetable);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'min:1'],
            'hall_id' => ['required', 'integer', 'min:1'],
            'day' => ['required', 'string', 'in:MONDAY,TUESDAY,WEDNESDAY,THURSDAY,FRIDAY,SATURDAY,SUNDAY'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $result = DB::transaction(function () use ($validated): array {
            // Query: schedule_class_active
            $activeClasses = DB::select(
                "SELECT class_id FROM classes
                WHERE class_id = :class_id AND status = 'ACTIVE'
                FOR SHARE",
                ['class_id' => $validated['class_id']],
            );

            if ($activeClasses === []) {
                return ['inactive_class' => true];
            }

            // Serialize schedule changes before checking for timetable conflicts.
            DB::statement('LOCK TABLE class_schedules IN SHARE ROW EXCLUSIVE MODE');

            // Query: hall_clash
            $hallClashes = DB::select(
                "SELECT cs.schedule_id, c.class_name, cs.start_time, cs.end_time
                FROM class_schedules cs
                JOIN classes c ON c.class_id = cs.class_id
                WHERE c.status = 'ACTIVE' AND cs.hall_id = :hall_id AND cs.day_of_week = :day
                  AND cs.start_time < :end_time AND cs.end_time > :start_time",
                [
                    'hall_id' => $validated['hall_id'],
                    'day' => $validated['day'],
                    'end_time' => $validated['end_time'],
                    'start_time' => $validated['start_time'],
                ],
            );

            // Query: teacher_clash
            $teacherClashes = DB::select(
                "SELECT cs.schedule_id, c.class_name, cs.start_time, cs.end_time
                FROM class_schedules cs
                JOIN classes c ON c.class_id = cs.class_id
                WHERE c.status = 'ACTIVE' AND cs.day_of_week = :day
                  AND c.teacher_id = (SELECT teacher_id FROM classes WHERE class_id = :class_id)
                  AND cs.start_time < :end_time AND cs.end_time > :start_time",
                [
                    'day' => $validated['day'],
                    'class_id' => $validated['class_id'],
                    'end_time' => $validated['end_time'],
                    'start_time' => $validated['start_time'],
                ],
            );

            if ($hallClashes !== [] || $teacherClashes !== []) {
                return [
                    'conflict' => true,
                    'hall_clash' => $hallClashes,
                    'teacher_clash' => $teacherClashes,
                ];
            }

            // Query: schedule_create
            $schedules = DB::select(
                'INSERT INTO class_schedules (class_id, hall_id, day_of_week, start_time, end_time)
                VALUES (:class_id, :hall_id, :day, :start_time, :end_time) RETURNING *',
                [
                    'class_id' => $validated['class_id'],
                    'hall_id' => $validated['hall_id'],
                    'day' => $validated['day'],
                    'start_time' => $validated['start_time'],
                    'end_time' => $validated['end_time'],
                ],
            );

            return [
                'conflict' => false,
                'schedule' => $schedules[0],
            ];
        });

        if ($result['inactive_class'] ?? false) {
            return response()->json(['message' => 'Schedules can only be created for active classes.'], 422);
        }

        if ($result['conflict']) {
            return response()->json([
                'message' => 'The requested time conflicts with an existing schedule.',
                'hall_clash' => $result['hall_clash'],
                'teacher_clash' => $result['teacher_clash'],
            ], 409);
        }

        return response()->json($result['schedule'], 201);
    }

    public function destroy(int $id): JsonResponse
    {
        // Query: schedule_delete
        $deleted = DB::delete(
            'DELETE FROM class_schedules WHERE schedule_id = :schedule_id',
            ['schedule_id' => $id],
        );

        if ($deleted === 0) {
            return response()->json(['message' => 'Schedule not found.'], 404);
        }

        return response()->json(['message' => 'Schedule deleted.']);
    }
}
