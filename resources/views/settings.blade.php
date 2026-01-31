@extends('layouts.app')
@section('title', "Transactions")
@section('content')


<h6 class="fw-semibold mb-3">Settings</h6>
<form class="bg-white p-3 rounded">
    <div class="mb-3">
        <label class="form-label small">Theme</label>
        <select class="form-select form-select-sm">
            <option>Light</option>
            <option>Dark</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label small">Currency</label>
        <select class="form-select form-select-sm">
            <option>USD</option>
            <option>EUR</option>
            <option>BDT</option>
        </select>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-secondary btn-sm">
            Export Data
        </button>
        <button type="button" class="btn btn-outline-danger btn-sm">
            Reset
        </button>
    </div>
</form>

@endsection