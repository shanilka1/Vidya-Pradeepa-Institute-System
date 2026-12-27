<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HallController extends Controller
{
    public function index(): JsonResponse
    {
        // Query: halls_list
        $halls = DB::select(
            'SELECT hall_id, hall_name, capacity FROM halls ORDER BY hall_name'
        );

        return response()->json($halls);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'hall_name' => ['required', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            // Query: hall_create
            $halls = DB::select(
                'INSERT INTO halls (hall_name, capacity) VALUES (:hall_name, :capacity) RETURNING *',
                [
                    'hall_name' => $validated['hall_name'],
                    'capacity' => $validated['capacity'],
                ],
            );
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23505') {
                return response()->json(['message' => 'A hall with this name already exists.'], 409);
            }

            throw $exception;
        }

        return response()->json($halls[0], 201);
    }
}
