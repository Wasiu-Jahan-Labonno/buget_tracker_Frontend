<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index() {
        $budget = Budget::firstOrCreate(
            ['user_id' => Auth::id()],
            ['amount' => 0]
        );
        return response()->json(['budget' => $budget->amount]);
    }

    public function update(Request $request) {
        $request->validate(['amount' => 'required|numeric|min:0']);
        $budget = Budget::updateOrCreate(
            ['user_id' => Auth::id()],
            ['amount' => $request->amount]
        );
        return response()->json(['budget' => $budget->amount]);
    }
}
