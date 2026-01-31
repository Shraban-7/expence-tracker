<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('category')->simplePaginate(10);
        return view('transactions', compact('transactions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required',
            'type' => 'required|integer',
            'amount' => 'required|numeric',
            'description' => 'nullable|string',
            'transaction_date' => 'required|date',
            'receipt' => 'nullable|mimes:jpg,png,jpeg,svg,avif,gif:max:4096',
        ]);

        $data['user_id'] = auth()->id();

        if ($request->hasFile('receipt')) {
            $data['receipt'] = upload_file($data['receipt'], 'receipt');
        }

        Transaction::create($data);

        return successResponse('Transaction save successfully');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|exists:transactions,id',
            'category_id' => 'required',
            'type' => 'required|integer',
            'amount' => 'required|numeric',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string',
            'receipt' => 'nullable|mimes:jpg,png,jpeg,svg,avif,gif:max:4096',
        ]);

        $data['user_id'] = auth()->id();

        if ($request->hasFile('receipt')) {
            delete_file($data['receipt']);
            $data['receipt'] = upload_file($data['receipt'], 'receipt');
        }

        $transaction = Transaction::find($data['id']);

        $transaction->update($data);

        return response()->json([
            'message' => 'Transaction updated successfully',
            'transaction' => $transaction->load('category')
        ]);
    }

}
