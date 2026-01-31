@extends('layouts.app')
@section('title', 'Categories')
@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-semibold m-0">Categories</h6>
        <button class="btn btn-outline-secondary btn-sm" id="addCategoryBtn">+ Add</button>
    </div>

    <div class="row g-2">
        @foreach ($categories as $category)
            <div class="col-6 col-md-3">
                <div class="card p-2 text-center category-item" data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                    data-type="{{ $category->type }}">
                    <div class="small text-muted">{{ $category->name }}</div>
                    <div class="fw-semibold">{{ money($category->transactions_sum_amount) }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="addCategoryForm">
                    @csrf
                    <div class="modal-header">
                        <h6 class="modal-title">Add Category</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label small">Name</label>
                            <input type="text" name="name" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Type</label>
                            <select name="type" class="form-select form-select-sm">
                                <option value="0">Expense</option>
                                <option value="1">Income</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="editCategoryForm">
                    @csrf
                    <input type="hidden" name="id" id="edit_category_id">
                    <div class="modal-header">
                        <h6 class="modal-title">Edit Category</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label small">Name</label>
                            <input type="text" name="name" id="edit_category_name"
                                class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Type</label>
                            <select name="type" id="edit_category_type" class="form-select form-select-sm">
                                <option value="0">Expense</option>
                                <option value="1">Income</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            $('#addCategoryBtn').on('click', function() {
                $('#addCategoryModal').modal('show');
            });

            $('#addCategoryForm').on('submit', function(e) {
                e.preventDefault();
                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('categories.store') }}",
                    method: "POST",
                    data: formData,
                    success: function(res) {
                        $('#addCategoryModal').modal('hide');
                        toastr.success(res.message);
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            Object.values(xhr.responseJSON.errors).forEach(err => toastr.error(
                                err[0]));
                        } else {
                            toastr.error('Something went wrong');
                        }
                    }
                });
            });

            $(document).on('click', '.category-item', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const type = $(this).data('type');

                $('#edit_category_id').val(id);
                $('#edit_category_name').val(name);
                $('#edit_category_type').val(type);

                $('#editCategoryModal').modal('show');
            });
            

            $('#editCategoryForm').on('submit', function(e) {
                e.preventDefault();
                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('categories.update') }}",
                    method: "POST",
                    data: formData,
                    success: function(res) {
                        $('#editCategoryModal').modal('hide');
                        toastr.success(res.message);
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            Object.values(xhr.responseJSON.errors).forEach(err => toastr.error(
                                err[0]));
                        } else {
                            toastr.error('Something went wrong');
                        }
                    }
                });
            });

        });
    </script>
@endpush
