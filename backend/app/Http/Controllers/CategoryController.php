<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use Exception;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $category;
    public function __construct(CategoryService $category)
    {
        $this->category = $category;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $user = auth()->user();


        $userId = $user->id;
        $category = $this->category->getCategory($request, $userId);
        return response()->json($category);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {

        try {
            $user = auth()->user();


            $userId = $user->id;
            $expense = $this->category->createCategory($request, $userId);


            return response()->json([
                'success' => true,
                'message' => 'category added successfully',


            ], 200);
        } catch (Exception $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while storing the details'
            ], 200);
        }
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {

            $expense = $this->category->updateCategory($request, $id);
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $expense = $this->category->destroyExpense($id);

        return response()->json(['message' => 'Expense deleted successfully!'], 200);
    }

    
}
