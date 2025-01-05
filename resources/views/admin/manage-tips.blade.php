@extends('layouts.adminNavigation')

@section('page-title', 'Manage Kitchen Tip')

@section('content')

    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4 class="card-title"> Kitchen Tip </h4>

                @if(session('success'))
                    <div class="alert alert-success" id="success-alert">
                        {{ session('success') }}
                    </div>
                @endif

                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <img src="{{ URL::asset('images/add.png')}}" style="max-width: 18px; margin-right: 5px; margin-top: -5px">
                    Add Kitchen Tip
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="recipesTable"  class="table text-center">
                        <thead class=" text-primary text-center">
                        <th> Image </th>
                        <th> Title </th>
                        <th>Description</th>
{{--                        <th> Active </th>--}}
                        <th> Action </th>
                        </thead>
                        <tbody>
                        @foreach ($kitchenTips as $kitchenTip)
                            <tr>
                                <td>
                                    <img src="{{ $kitchenTip->image ? asset('images/' . $kitchenTip->image) : asset('images/category.png') }}"
                                         alt="Category Image"
                                         style="width: 70px; height: 70px; border-radius: 50%;">
                                </td>
                                <td>{{ $kitchenTip->title }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($kitchenTip->description, 50) }}</td>
{{--                                <td>--}}
{{--                                    <label class="switch">--}}
{{--                                        <input type="checkbox" onchange="toggleStatus(event, {{ $kitchenTip->id }})" {{ $kitchenTip->is_active ? 'checked' : '' }}>--}}
{{--                                        <span class="slider round"></span>--}}
{{--                                    </label>--}}
{{--                                </td>--}}

                                <td>

                                    <a href="#" class="btn btn-success btn-sm"
                                       data-bs-toggle="modal" data-bs-target="#editUserModal"
                                       onclick="loadUserData({{ $kitchenTip->id }}, '{{ $kitchenTip->title }}', '{{ $kitchenTip->description }}')">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.manageKitchenTip.destroy', $kitchenTip->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(event, this)">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.manageKitchenTip.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addUserModalLabel">Add New Kitchen Tip</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Title</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Description</label>
                            <textarea type="text" rows="5" class="form-control" id="type" name="type" required>
                            </textarea>
                        </div>

                        <div class="mb-3">
                            <label for="category_image" class="form-label">Tip Image</label>
                            <input type="file" class="form-control" id="category_image" name="category_image">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add Kitchen Tip</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editCategoryForm" action="{{ route('admin.manageKitchenTip.update', ':id') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editUserModalLabel">Edit Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editCategoryId" name="id">

                        <div class="mb-3">
                            <label for="editTitle" class="form-label">Title</label>
                            <input type="text" class="form-control" id="editTitle" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="editDescription" class="form-label">Description</label>
                            <textarea type="text" rows="5" class="form-control" id="editDescription" name="description" required>
                        </textarea>
                        </div>

                        <div class="mb-3">
                            <label for="category_image" class="form-label">Tip Image</label>
                            <input type="file" class="form-control" id="category_image" name="category_image">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <script>
        // Initialize DataTable
        $(document).ready(function() {
            $('table').DataTable();
        });

        $(document).ready(function () {
            // Check if DataTable is already initialized
            if ($.fn.dataTable.isDataTable('#recipesTable')) {
                // Destroy the existing DataTable instance before reinitializing
                $('#recipesTable').DataTable().destroy();
            }

            // Initialize the DataTable
            $('#recipesTable').DataTable({
                "paging": true,           // Enable pagination
                "searching": true,        // Enable search
                "ordering": true,         // Enable ordering/sorting
                "info": true,             // Display info about the table (e.g., showing 1 to 10 of 50 entries)
                "autoWidth": false,       // Disable automatic column width adjustment
                "responsive": true        // Make the table responsive on smaller screens
            });
        });

    </script>
    <script>
        function loadUserData(id, title, description) {
            $('#editCategoryId').val(id);
            $('#editTitle').val(title);  // Use correct ID
            $('#editDescription').val(description);  // Use correct ID

            const form = $('#editCategoryForm');
            form.attr('action', form.attr('action').replace(':id', id));
        }

        function confirmDelete(event, button) {
            event.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = button.closest('form');
                    if (form) {
                        form.submit();
                    }
                }
            });
        }

        setTimeout(() => {
            const alert = document.getElementById('success-alert');
            if (alert) {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = "0";
                setTimeout(() => alert.remove(), 500);
            }
        }, 5000);

        function toggleStatus(event, categoryId) {
            const isActive = event.target.checked ? 1 : 0;  // 1 for checked (active), 0 for unchecked (inactive)

            // Send AJAX request to update the status
            fetch(`/admin/manageCategory/toggle-status/${categoryId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ is_active: isActive })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Status updated successfully!');
                    } else {
                        console.log('Error updating status');
                    }
                })
                .catch(error => console.error('Error:', error));
        }

    </script>

@endsection
