<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Enums\TransactionType;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // $categories = Category::all();

        // $query = Transaction::with('category')->where('user_id', Auth::id())->latest();

        // if ($request->filled('category')) {
        //     $query->where('category_id', $request->category);
        // }
        // if ($request->filled('start_date') && $request->filled('end_date')) {
        //     $query->whereBetween('transaction_date', [$request->start_date, $request->end_date]);
        // }

        // $transactions = $query->paginate(15);

        // return view('home', compact('categories', 'transactions'));

        $now = Carbon::now(); 

        $totalIncome = Transaction::where('type', TransactionType::INCOME->value)
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');

        $totalExpense = Transaction::where('type', TransactionType::EXPENSE->value)
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');
            
        $balance = $totalIncome - $totalExpense;

        // Monthly Summary Data (for Chart.js)
        // Query for income/expense by month in the last 6 months
        // This requires a more complex DB query/collection manipulation.

        // Top 5 Expense Categories
        $topExpenses = Transaction::selectRaw('category_id, sum(amount) as total')
            ->where('type', 'expense')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->limit(5)
            ->with('category')
            ->get();

        return view('home', compact('totalIncome', 'totalExpense', 'balance', 'topExpenses'));
    }
}
