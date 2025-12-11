<?php

namespace App\Services;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ExpenseService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function createExpense(Request $request, $userId)
    {
        
        
        $previousTotal = Expense::where('user_id', $userId)
            ->sum('amount'); 
    
        // Create a new expense
        $expense = new Expense();
        $expense->name = $request->name;
        $expense->amount = $request->amount;
        $expense->category = $request->category;
        $expense->date = $request->date;
        $expense->user_id = $userId;
    
        $expense->total = $previousTotal + $expense->amount;
    
        $expense->save();
    
    
        return $expense;
    }
    
    public function updateExpense(Request $request,$id)
    {
        $expense = Expense::findOrFail($id);
        $expense->name = $request->name;
        $expense->amount = $request->amount;
        $expense->category = $request->category;
        $expense->date = $request->date;
        $expense->save();
        return $expense;

    }
    public function destroyExpense($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();
        return true;    

    }
    public function totalExpense(Request $request,$userId)
    {
        $totalExpenses = Expense::select('total')
        ->where('user_id', $userId)
        ->latest('created_at') // Sort by date in descending order, so the latest record comes first
        ->first(); // Get only the last row
    
    return $totalExpenses;
  }
}
