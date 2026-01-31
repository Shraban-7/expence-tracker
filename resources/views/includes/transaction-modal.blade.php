<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="transactionForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title" id="addModalLabel">Add Transaction</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-2">
                            <label class="form-label small">Amount</label>
                            <input type="number" name="amount" class="form-control form-control-sm"
                                placeholder="Enter amount" />
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Category</label>
                            <select name="category_id" id="categorySelect" class="form-select form-select-sm">
                                <option value="">-- Select Category --</option>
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
                                    <input class="form-check-input" type="radio" name="type" id="expense"
                                        value="{{ \App\Enums\TransactionType::EXPENSE->value }}"
                                        {{ old('type', \App\Enums\TransactionType::EXPENSE->value) == \App\Enums\TransactionType::EXPENSE->value ? 'checked' : '' }}>
                                    <label class="form-check-label" for="expense">
                                        {{ \App\Enums\TransactionType::EXPENSE->label() }}
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="income"
                                        value="{{ \App\Enums\TransactionType::INCOME->value }}"
                                        {{ old('type', \App\Enums\TransactionType::EXPENSE->value) == \App\Enums\TransactionType::INCOME->value ? 'checked' : '' }}>
                                    <label class="form-check-label" for="income">
                                        {{ \App\Enums\TransactionType::INCOME->label() }}
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Date</label>
                            <input type="date" name="transaction_date" class="form-control form-control-sm" />
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Note</label>
                            <textarea name="description" class="form-control form-control-sm" rows="2"></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Receipt Image</label>
                            <input type="file" name="receipt" class="form-control form-control-sm"/>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" id="saveTransactionBtn" class="btn btn-primary btn-sm">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const $typeRadios = $('input[name="type"]');
        const $categorySelect = $('#categorySelect');
        const $categoryOptions = $categorySelect.find('option');

        function filterCategories(selectedType) {
            $categorySelect.val('');

            $categoryOptions.each(function() {
                const optionType = $(this).data('type');

                // FIX: check for undefined, NOT falsy
                if (optionType === undefined) {
                    $(this).prop('hidden', false);
                    return;
                }

                $(this).prop('hidden', optionType != selectedType);
            });
        }

        $typeRadios.on('change', function() {
            filterCategories($(this).val());
        });

        const $checkedRadio = $('input[name="type"]:checked');
        if ($checkedRadio.length) {
            filterCategories($checkedRadio.val());
        }

        $('#saveTransactionBtn').on('click', function(e) {
            e.preventDefault();

            const form = $('#transactionForm')[0];
            const formData = new FormData(form);

            $.ajax({
                url: "{{ route('transactions.store') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#addModal').modal('hide');
                    form.reset();
                    toastr.success(response.message);
                    window.location.reload();
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        Object.values(errors).forEach(err => {
                            toastr.error(err[0]);
                        });
                    } else {
                        toastr.error('Something went wrong');
                    }
                }
            });
        });
    });
</script>
