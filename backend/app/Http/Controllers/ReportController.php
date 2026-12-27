<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function dashboardCounts(): JsonResponse
    {
        // Query: dashboard_counts
        $counts = DB::select(
            'SELECT (
                SELECT COUNT(*)
                FROM students
                WHERE status = \'ACTIVE\'
            ) AS students,
            (
                SELECT COUNT(*)
                FROM teachers
            ) AS teachers,
            (
                SELECT COUNT(*)
                FROM classes
                WHERE status = \'ACTIVE\'
            ) AS classes,
            (
                SELECT COALESCE(SUM(total_amount), 0)
                FROM payments
                WHERE status = \'COMPLETED\'
                    AND payment_date >= CURRENT_DATE
                    AND payment_date < CURRENT_DATE + 1
            ) AS today_collection'
        );

        return response()->json($counts[0]);
    }

    public function monthlyProfit(): JsonResponse
    {
        // Query: monthly_profit
        $profits = DB::select(
            'WITH income AS (
                SELECT date_trunc(\'month\', p.payment_date)::date AS month,
                    SUM(tp.institute_commission) AS commission
                FROM teacher_payments tp
                JOIN payment_details pd ON pd.detail_id = tp.detail_id
                JOIN payments p ON p.payment_id = pd.payment_id
                    AND p.payment_date = pd.payment_date
                WHERE p.status = \'COMPLETED\'
                GROUP BY 1
            ), costs AS (
                SELECT date_trunc(\'month\', expense_date)::date AS month,
                    SUM(amount) AS expenses
                FROM expenses
                GROUP BY 1
            )
            SELECT month,
                COALESCE(commission, 0) AS commission,
                COALESCE(expenses, 0) AS expenses,
                COALESCE(commission, 0) - COALESCE(expenses, 0) AS profit
            FROM income
            FULL JOIN costs USING (month)
            ORDER BY month DESC'
        );

        return response()->json($profits);
    }
}
