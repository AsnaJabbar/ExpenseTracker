<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function getCategory(Request $request,$userId)
     {

        $category = Category::select('name','id')->where('user_id', $userId)->get();
        return $category;
     }

     public function createCategory(Request $request, $userId)
    {
     $category=new Category();
     $category->name=$request->name;
     $category->user_id=$userId;
     $category->save();
     return $category;
     
    }
    public function destroyExpense($id)
    {
        $category =Category::find($id);
        $category->delete();
        return $category;
    }
    public function updateCategory(Request $request,$id)
    {
       $category = Category::find($id);
       $category->name=$request->name;
       $category->save();
       return $category;

    }
}
