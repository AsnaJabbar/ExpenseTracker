<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChartDataController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\UserController;
use App\Services\ExpenseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;




Route::post('/register', [UserController::class, 'register'])->name('register');
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');


Route::get('/user', function (Request $request) {

    return $request->user();

})->middleware('auth:sanctum');



Route::name('user.')->group(function () {



    Route::get('expense/edit/{id}', [ExpenseController::class, 'edit'])->name('.edit');

    Route::get('/destroy', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::post('/category', [CategoryController::class, 'create'])->name('category');
    Route::get('/categorylist', [CategoryController::class, 'index'])->name('list');


})->middleware('auth:sanctum');
Route::name('user.')->middleware('auth:sanctum')->group(function () {
    Route::post('expense/create', [ExpenseController::class, 'create'])->name('create');
    Route::get('expense/index', [ExpenseController::class, 'index'])->name('.index');
    Route::get('expense/edit/{id}', [ExpenseController::class, 'edit'])->name('expense.edit');
    Route::post('expense/update/{id}', [ExpenseController::class, 'update'])->name('expense.update');

 Route::delete('expense/destroy/{id}', [ExpenseController::class, 'destroy'])->name('expense.destroy');
   Route::post('category',[CategoryController::class, 'create'])->name('category.create');
    Route::get('category/list', [CategoryController::class, 'index'])->name('category.list');
    Route::delete('category/destroy/{id}', [categoryController::class, 'destroy'])->name('category.destroy');
    Route::post('category/update/{id}', [categoryController::class, 'update'])->name('category.update');

    Route::get('/chart-data',[ChartDataController::class, 'index'])->name('chart.index');
    Route::get('/line-chart', [ChartDataController::class, 'linechart'])->name('line.chart');
    Route::get('/lastweekdata', [ChartDataController::class, 'lastweekdata'])->name('lastweek.data');

    Route::get('/total-expenses',  [ExpenseController::class, 'total'])->name('total.expense');
}); 





