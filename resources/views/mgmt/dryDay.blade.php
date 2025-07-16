@extends('layouts.app') {{-- Make sure this includes Bootstrap --}}

@section('content')
<div class="container-fluid px-5">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-0">Events</h4>
                </div>
                <div class="col-3">
                    <div class="text-center">
                        <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Add"
                            href="javascript:void(0)"><i class="ti ti-plus"></i> Add New Event</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
        <strong>{{ session('success') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
        <strong>{{ session('error') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    <div class="product-list">
        <div class="card">
            <div class="card-body p-3">
                <table class="table align-middle text-nowrap mb-0 text-center">
                    <thead>
                        <tr>
                            <th scope="col">Sr.No</th>
                            <th scope="col">Event Name</th>
                            <th scope="col">Date</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="userRow">
                            <td class="text-center">
                                <h6 class="fw-semibold mb-0">1</h6>
                            </td>
                            <td class="text-center">
                                <h6 class="fw-semibold mb-0">Sample Event</h6>
                            </td>
                            <td class="text-center">
                                <p class="mb-0 fw-normal">12-12-2025</p>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <a class="fs-6 text-muted" href="javascript:void(0)" data-bs-toggle="dropdown"
                                        aria-expanded="false" data-bs-placement="top" data-bs-title="Options">
                                        <i class="ti ti-dots-vertical"></i>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item text-primary" data-bs-toggle="modal"
                                                data-bs-target="#edit" href="javascript:void(0)">
                                                <i class="ti ti-pencil"></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item text-danger sa-confirm" data-id=""
                                                data-name=""><i class="ti ti-trash"></i> Delete</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4"> No Data Found !</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-body-secondary">
                <!-- Pagination or other footer content -->
            </div>
        </div>

        <!-- Add Event Modal -->
        <div class="modal fade" id="Add" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEventModalLabel">Add New Event</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="event_name" class="form-label">Event Name</label>
                                <input type="text" class="form-control" id="event_name" name="event_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="event_date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="event_date" name="event_date" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Event</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Event Modal -->
        <div class="modal fade" id="edit" tabindex="-1" aria-labelledby="editEventModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editEventModalLabel">Edit Event</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" name="event_id" id="edit_event_id" value="">
                            <div class="mb-3">
                                <label for="edit_event_name" class="form-label">Event Name</label>
                                <input type="text" class="form-control" id="edit_event_name" name="event_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_event_date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="edit_event_date" name="event_date" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Event</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // JavaScript to handle edit modal population (example)
    document.addEventListener('DOMContentLoaded', function() {
        // When edit button is clicked, populate the modal with data
        $('[data-bs-target="#edit"]').on('click', function() {
            var row = $(this).closest('tr');
            var eventId = row.find('td:eq(0)').text().trim();
            var eventName = row.find('td:eq(1) h6').text().trim();
            var eventDate = row.find('td:eq(2) p').text().trim();

            $('#edit_event_id').val(eventId);
            $('#edit_event_name').val(eventName);
            $('#edit_event_date').val(eventDate);
        });
    });
</script>
@endsection