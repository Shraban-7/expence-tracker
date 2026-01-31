@extends('layouts.app')
@section('title', 'Transactions')
@section('content')

    <h6 class="fw-semibold">Transactions</h6>

    <ul class="list-group">
        @foreach ($transactions as $transaction)
            <li class="list-group-item transaction-item" data-id="{{ $transaction->id }}"
                data-category="{{ $transaction->category_id }}" data-type="{{ $transaction->type }}"
                data-amount="{{ $transaction->amount }}" data-date="{{ $transaction->transaction_date->format('Y-m-d') }}"
                data-receipt="{{ $transaction->receipt }}" data-image="{{ storage_url($transaction->receipt) }}" data-description="{{ $transaction->description }}">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small fw-semibold">{{ $transaction->category->name }}</div>
                        <div class="text-muted small">{{ $transaction->transaction_date->format('M d') }}</div>
                    </div>
                    <div class="{{ $transaction->type == 1 ? 'amount-income' : 'amount-expense' }}">
                        {{ $transaction->type == 1 ? '+' : '-' }} {{ money($transaction->amount) }}
                    </div>
                </div>
            </li>
        @endforeach
    </ul>


    <div class="modal fade" id="editTransactionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Edit Transaction</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="editTransactionForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" id="edit_id">

                        <div class="mb-2">
                            <label class="form-label small">Amount</label>
                            <input type="number" name="amount" id="edit_amount" class="form-control form-control-sm">
                        </div>

                        <div class="mb-2">
                            <label class="form-label small">Category</label>
                            <select name="category_id" id="edit_category" class="form-select form-select-sm">
                                @foreach (getCategories() as $category)
                                    <option value="{{ $category->id }}" data-type="{{ $category->type }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small">Type</label>
                            <div class="d-flex gap-3 small">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" value="0"
                                        id="edit_expense">
                                    <label class="form-check-label" for="edit_expense">Expense</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" value="1"
                                        id="edit_income">
                                    <label class="form-check-label" for="edit_income">Income</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small">Date</label>
                            <input type="date" name="transaction_date" id="edit_date"
                                class="form-control form-control-sm">
                        </div>

                        <div class="mb-2">
                            <label class="form-label small">Note</label>
                            <textarea name="description" id="edit_description" class="form-control form-control-sm"></textarea>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small">Receipt Image</label>
                            <input type="file" name="receipt" class="form-control form-control-sm" />
                            <img id="edit_receipt_preview" src="" alt="Receipt Image" class="img-fluid mt-2"
                                style="display:none; max-height:150px;" />
                        </div>

                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="updateTransactionBtn" class="btn btn-primary btn-sm">Update</button>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            $(document).on('click', '.transaction-item', function() {

                $('#edit_id').val($(this).data('id'));
                $('#edit_amount').val($(this).data('amount'));
                $('#edit_date').val($(this).data('date'));

                $('#edit_description').val($(this).data('description'));
                $('#edit_category').val($(this).data('category'));

                const type = $(this).data('type');
                $(`input[name="type"][value="${type}"]`).prop('checked', true);

                const receipt = $(this).data('receipt');
                const image = $(this).data('image');
                if (receipt) {
                    $('#edit_receipt_preview').attr('src', image).show();
                } else {
                    $('#edit_receipt_preview').hide();
                }

                $('#editTransactionModal').modal('show');
            });

            $('#updateTransactionBtn').on('click', function(e) {
                e.preventDefault();

                const form = $('#editTransactionForm')[0];
                const formData = new FormData(form);

                $.ajax({
                    url: "{{ route('transactions.update') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        $('#editTransactionModal').modal('hide');
                        toastr.success(res.message);

                        location.reload();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            Object.values(xhr.responseJSON.errors).forEach(err => toastr.error(err[0]));
                        } else {
                            toastr.error('Something went wrong');
                        }
                    }
                });
            });
        </script>
    @endpush

@endsection
