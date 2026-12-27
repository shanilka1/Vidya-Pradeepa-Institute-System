<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function categories(): JsonResponse
    {
        // Query: expense_categories_list
        $categories = DB::select(
            'SELECT category_id, category_name
            FROM expense_categories
            ORDER BY category_name'
        );

        return response()->json($categories);
    }

    public function store(Request $request): JsonResponse
    {
        if (config('app.env') !== 'local') {
            return response()->json(['message' => 'Expense creation is available only in the local environment.'], 403);
        }

        $userId = filter_var(config('app.dev_user_id'), FILTER_VALIDATE_INT);

        if ($userId === false || $userId < 1) {
            return response()->json(['message' => 'DEV_USER_ID is not configured with a valid user ID.'], 503);
        }

        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'min:1'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'expense_date' => ['required', 'date_format:Y-m-d'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            // Query: expense_create
            $expenses = DB::select(
                'INSERT INTO expenses (
                    category_id,
                    recorded_by,
                    amount,
                    expense_date,
                    description
                )
                VALUES (
                    :category_id,
                    :user_id,
                    :amount,
                    :expense_date,
                    :description
                )
                RETURNING *',
                [
                    'category_id' => $validated['category_id'],
                    'user_id' => $userId,
                    'amount' => $validated['amount'],
                    'expense_date' => $validated['expense_date'],
                    'description' => $validated['description'] ?? null,
                ],
            );
        } catch (QueryException $exception) {
            if (($exception->errorInfo[0] ?? null) === '23503') {
                return response()->json(['message' => 'The selected category or configured user does not exist.'], 422);
            }

            throw $exception;
        }

        return response()->json($expenses[0], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'from_date' => ['required', 'date_format:Y-m-d'],
            'to_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:from_date'],
        ]);

        // Query: expenses_list
        $expenses = DB::select(
            'SELECT e.expense_id,
                e.expense_date,
                ec.category_name,
                e.amount,
                e.description,
                u.username
            FROM expenses e
            JOIN expense_categories ec ON ec.category_id = e.category_id
            JOIN users u ON u.user_id = e.recorded_by
            WHERE e.expense_date BETWEEN :from_date AND :to_date
            ORDER BY e.expense_date DESC',
            [
                'from_date' => $validated['from_date'],
                'to_date' => $validated['to_date'],
            ],
        );

        return response()->json($expenses);
    }

    public function byCategory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'from_date' => ['required', 'date_format:Y-m-d'],
            'to_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:from_date'],
        ]);

        // Query: expenses_by_category
        $expenses = DB::select(
            'SELECT ec.category_name,
                SUM(e.amount) AS total
            FROM expenses e
            JOIN expense_categories ec ON ec.category_id = e.category_id
            WHERE e.expense_date BETWEEN :from_date AND :to_date
            GROUP BY ec.category_name
            ORDER BY total DESC',
            [
                'from_date' => $validated['from_date'],
                'to_date' => $validated['to_date'],
            ],
        );

        return response()->json($expenses);
    }
}
