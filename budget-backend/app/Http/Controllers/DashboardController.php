<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;

class DashboardController extends Controller
{
    // Show dashboard data
    public function index(Request $request)
    {
        $user = $request->user();

        // Total monthly budget, total spent, savings, transactions
        $totalSpent = $user->expenses()->sum('amount');
        $stats = [
            ['id'=>'1','label'=>'Total Spent','value'=> '$'.$totalSpent],
            ['id'=>'2','label'=>'Savings','value'=> '$'.($user->budget - $totalSpent)],
            ['id'=>'3','label'=>'Transactions','value'=> $user->expenses()->count()],
        ];

        // Recent activities (latest 10)
        $activities = $user->expenses()->latest()->take(10)->get(['title','amount','id']);

        // Pie chart data (sum per category)
        $pieData = $user->expenses()
            ->selectRaw('category as name, SUM(amount) as amount')
            ->groupBy('category')
            ->get()
            ->map(function($e){
                return [
                    'name'=>$e->name,
                    'amount'=>$e->amount,
                    'color'=> '#'.substr(md5($e->name),0,6),
                    'legendFontColor'=>'#333',
                    'legendFontSize'=>12
                ];
            });

        // Line chart monthly spending (last 6 months)
        $months = now()->subMonths(5)->monthsUntil(now());
        $monthlySums = [];
        foreach ($months as $month) {
            $sum = $user->expenses()
                        ->whereMonth('created_at', $month->month)
                        ->whereYear('created_at', $month->year)
                        ->sum('amount');
            $monthlySums[] = $sum;
        }

        $lineData = [
            'labels' => $months->map(fn($m)=> $m->format('M'))->toArray(),
            'datasets' => [
                ['data'=> $monthlySums, 'strokeWidth'=>2, 'color'=> fn()=> '#3b82f6']
            ]
        ];

        return response()->json(compact('stats','activities','pieData','lineData'));
    }

    // Set user monthly budget
    public function setBudget(Request $request)
    {
        $request->validate(['budget' => 'required|numeric|min:0']);
        $user = $request->user();
        $user->budget = $request->budget;
        $user->save();

        return response()->json(['message'=>'Budget updated','budget'=>$user->budget]);
    }

    // Add new expense
    public function addExpense(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:100'
        ]);

        $expense = $request->user()->expenses()->create([
            'title' => $request->title,
            'amount' => $request->amount,
            'category' => $request->category ?? 'Other'
        ]);

        return response()->json(['message'=>'Expense added','expense'=>$expense]);
    }
}
