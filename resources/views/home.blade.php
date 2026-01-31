@extends('layouts.app')
@section('title', "Home")
@section('content')

    <div class="row g-2">
        <div class="col-6 col-md-4">
            <div class="card-summary p-3 text-center bg-white">
                <div class="label text-muted small">Total Income</div>
                <div class="value amount-income">{{ money($totalIncome) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card-summary p-3 text-center bg-white">
                <div class="label text-muted small">Total Expense</div>
                <div class="value amount-expense">{{ money($totalExpense) }}</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card-summary p-3 text-center bg-white">
                <div class="label text-muted small">Balance</div>
                <div class="value">{{ money($balance) }}</div>
            </div>
        </div>
    </div>
@endsection