<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Enums\TransactionType;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'monthly');
        $currentMonth = $request->get('month', Carbon::now()->format('Y-m'));
        $currentYear = $request->get('year', Carbon::now()->year);

        $date = Carbon::parse($currentMonth);

        $query = Transaction::with('category');

        if ($type === 'monthly') {
            $query->whereMonth('transaction_date', $date->month)
                ->whereYear('transaction_date', $date->year);
        } else {
            $query->whereYear('transaction_date', $currentYear);
        }

        $transactions = $query->get();

        $overview = [
            'labels' => ['Income', 'Expense'],
            'data' => [
                $transactions->where('type', TransactionType::INCOME->value)->sum('amount'),
                $transactions->where('type', TransactionType::EXPENSE->value)->sum('amount')
            ]
        ];

        $expenseGroups = $transactions->where('type', TransactionType::EXPENSE->value)
            ->groupBy(fn($tx) => $tx->category->name)
            ->map(fn($group) => $group->sum('amount'));

        $expense = [
            'labels' => $expenseGroups->keys()->toArray(),
            'data' => $expenseGroups->values()->toArray()
        ];

        $format = ($type === 'monthly') ? 'd' : 'M';
        $trendData = $transactions->groupBy(fn($tx) => $tx->transaction_date->format($format))
            ->map(fn($group) => $group->sum('amount'));

        $trend = [
            'labels' => $trendData->keys()->toArray(),
            'data' => $trendData->values()->toArray()
        ];

        return view('reports', compact('currentMonth', 'currentYear', 'overview', 'expense', 'trend', 'type'));
    }
}
