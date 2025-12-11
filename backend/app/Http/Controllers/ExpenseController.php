<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Services\ExpenseService;
use Exception;

use Illuminate\Http\Request;


class ExpenseController extends Controller
{
    protected $expenseservice;
    public function __construct(ExpenseService $expenseservice)
    {
        $this->expenseservice = $expenseservice;

    }
   public function index(Request $request)
{
    try {
       
        $user = auth()->user();
       
    
        $userId = $user->id;

        $expenses = Expense::where("user_id", $userId)->get();

        if ($expenses->isEmpty()) {
            
            return response()->json([
                'success' => false,
                'message' => 'No expenses found for this user.',
            ], 404);
        }

       
        return response()->json([
            'success' => true,
            'data' => $expenses,
        ]);
    } catch (Exception $e) {
       
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while fetching expenses.',
        ], 500);
    }
}

    public function create(Request $request)
    {
        try {
        
            $user = auth()->user();
            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }
        
            $userId = $user->id;

            
            
            
            $expense = $this->expenseservice->createExpense($request, $userId);
          
        

            return response()->json([
                'success' => true,
                'message' => 'Details successfully stored',
                'data' => $expense,
            ], 200);
        } catch (Exception $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while storing the details'
            ], 200);
        }
    }
    public function edit(string $id)
    
    {
        try{
        $expense = Expense::findOrFail($id);

        return response()->json( $expense);

    } catch (Exception $e) {
        report($e);
        return response()->json([
            'success' => false,
            'message' => 'id is not existing'
        ], 200);
    }  
}public function update(Request $request, string $id)
{
    try {

        $expense = $this->expenseservice->updateExpense( $request,$id);
        return response()->json([
            'status' => 'success',
            'message' => ' details successfully updated',
           
        ], 200);
    } catch (Exception $e) {
        report($e);
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong during the update'
        ], 500);
    }
}
public function destroy($id)
{
   
    $expense = $this->expenseservice->destroyExpense( $id);

    return response()->json(['message' => 'Expense deleted successfully!'], 200);
}
public function total(Request $request)
{
    try{
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    
        $userId = $user->id;
        $expense = $this->expenseservice->totalExpense($request, $userId);
        return response()->json([
            'status'=> 'success',
            'message'=> 'get total expense
            ','data'=> $expense
            ], 200); } catch (Exception $e) {
                report($e);
                return response()->json([
                    'status' => 'error',
                    'message' => 'Something went wrong '
                ], 500);
            }


}
}