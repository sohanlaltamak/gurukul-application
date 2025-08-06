<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TadaFund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    public function submitExpense(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fund_type' => 'required|in:Local,Out Station',
            'travel_mode' => 'required|string',
            'traveled_km' => 'required|numeric',
            'TA_expenses' => 'required|numeric',
            'DA_expenses' => 'required|numeric',
            'other_expenses' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $user = $request->user();

        $expenseData = $request->all();
        $expenseData['seller_id'] = $user->id;
        $expenseData['other_expenses'] = $request->other_expenses ?? 0;
        $expenseData['total_expenses'] = $request->TA_expenses + $request->DA_expenses + ($request->other_expenses ?? 0);
        $expenseData['added_date'] = now();

        // Handle file uploads
        $fileFields = ['start_km_doc', 'end_km_doc', 'ta_doc', 'da_doc', 'miss_exp1st_doc', 'miss_exp2nd_doc', 'miss_exp3rd_doc'];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $path = $request->file($field)->store('expense_docs', 'public');
                $expenseData[$field] = $path;
            }
        }

        $expense = TadaFund::create($expenseData);

        return response()->json([
            'status' => true,
            'message' => 'Expense submitted successfully',
            'data' => ['expense_id' => $expense->id]
        ]);
    }

    public function getMyExpenses(Request $request)
    {
        $user = $request->user();

        $expenses = TadaFund::where('seller_id', $user->id)
                           ->orderBy('created_at', 'desc')
                           ->paginate(20);

        return response()->json([
            'status' => true,
            'data' => [
                'expenses' => $expenses->items(),
                'pagination' => [
                    'current_page' => $expenses->currentPage(),
                    'total_pages' => $expenses->lastPage(),
                    'per_page' => $expenses->perPage(),
                    'total' => $expenses->total(),
                ]
            ]
        ]);
    }

    public function getExpenseDetails(Request $request, $expenseId)
    {
        $user = $request->user();

        $expense = TadaFund::where('id', $expenseId)
                          ->where('seller_id', $user->id)
                          ->first();

        if (!$expense) {
            return response()->json([
                'status' => false,
                'message' => 'Expense not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => ['expense' => $expense]
        ]);
    }
}
