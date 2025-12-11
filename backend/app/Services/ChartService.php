<?php

namespace App\Services;

use App\Models\Expense;
use Illuminate\Http\Request;

class ChartService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function getChartData($userId)
    {
        $data = Expense::select('category', 'amount')->where('user_id', $userId)->get(); // Adjust columns as needed

   
        $labels = $data->pluck('category'); 
        $values = $data->pluck('amount'); 

        return response()->json([
            'labels' => $labels,
            'data' => $values,
        ]);
    }
    public function lineChartData($request,$userId)
    {
         // Group data by year and month to get monthly totals
         $data = Expense::selectRaw('YEAR(date) as year, MONTH(date) as month, SUM(amount) as total_amount, COUNT(*) as entry_count')
         ->where('user_id', $userId)
         ->groupByRaw('YEAR(date), MONTH(date)')
         ->get();
 
     $labels = [];
     $values = [];
 
     foreach ($data as $entry) {
         // Format the label to show the year and month (e.g., "2024-01" for January 2024)
         $labels[] = $entry->year . '-' . str_pad($entry->month, 2, '0', STR_PAD_LEFT);
 
         // If the month has only one entry, use the original amount; otherwise, use the summed total
         $values[] = $entry->entry_count > 1 ? $entry->total_amount : Expense::where('user_id', $userId)
             ->whereYear('date', $entry->year)
             ->whereMonth('date', $entry->month)
             ->value('amount');
     }
 
     return response()->json([
         'labels' => $labels,
         'data' => $values,
     ]);
    }
    public function lastWeekData(Request $request,$userId)
    {
        $startDate = now()->subDays(7)->startOfDay();
        $endDate = now()->endOfDay();
    
        $expenses = Expense::where('user_id', $userId)
                            ->whereBetween('date', [$startDate, $endDate])
                            ->orderBy('date', 'asc')
                            ->get(['date', 'amount']); // Select only 'date' and 'amount' fields

     $formattedExpenses = $expenses->map(function ( $expense): array {
                                return [
                                    'labels' => $expense->date,
                                    'data' => $expense->amount,
                                
                                ];
                            });
      // Return the data as a JSON response
    return response()->json([
        'userId' => $userId,
        'expenses' => $formattedExpenses,
    ]);
       
    }
    
}
