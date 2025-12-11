<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Services\ChartService;
use Illuminate\Http\Request;

class ChartDataController extends Controller
{
    protected $Chartservice;
    public function __construct(ChartService $Chartservice)
    {
        $this->Chartservice = $Chartservice;
    }
    
    public function index()
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }

        $userId = $user->id;
        $barchartdata= $this->Chartservice->getChartData($userId);
       return response()->json([
        'data'=> $barchartdata]);
    }
    public function linechart(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
        
        $userId = $user->id;
    
      $monthlydata= $this->Chartservice->lineChartData($request,$userId);
       return response()->json([
        'data'=> $monthlydata]);
    }
    public function lastweekdata(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
        
        $userId = $user->id;
        $lastweekdata= $this->Chartservice->lastWeekData($request,$userId);
        return response()->json([
            'data'=>$lastweekdata]); 
    }
    
}
