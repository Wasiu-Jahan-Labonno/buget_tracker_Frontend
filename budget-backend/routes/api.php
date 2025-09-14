<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('/user', function (Request $request) {
//         return $request->user();
//     });
//     Route::post('/logout', [AuthController::class, 'logout']);
//     });

Route::middleware('auth:sanctum')->group(function () {
     Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
   
    Route::get('/budget', [BudgetController::class,'index']);
    Route::post('/budget', [BudgetController::class,'update']);
    Route::get('/expenses', [ExpenseController::class,'index']);
    Route::post('/expenses', [ExpenseController::class,'store']);
});

?>