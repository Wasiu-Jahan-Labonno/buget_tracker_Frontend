<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index() {
        $expenses = Expense::where('user_id', Auth::id())->get();
        return response()->json($expenses);
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);
        $expense = Expense::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'amount' => $request->amount
        ]);
        return response()->json($expense, 201);
    }
}
