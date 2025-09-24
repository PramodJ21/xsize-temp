@extends('layouts.app')

@section('content')
    <div class="container-fluid px-5" style="max-width: -webkit-fill-available;">
        <div class="container">
            <form class="form-horizontal" id="myform" method="POST" action="{{ route('flr3a.report') }}">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-4 align-content-center">
                                        FLR - 3A FORM
                                    </div>
                                    <div class="col-md-8">
                                        <span class="float-end">
                                            <a class="btn btn-sm btn-danger" href="new_flr_3a.php">
                                                NEW FLR-3A</a>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="mb-2 row">
                                    <label class="col-sm-3 form-label">Start Date:</label>
                                    <div class="col-sm-8">
                                        <div class="input-group">
                                            <input type="text" class="form-control date-picker start_date_picker"
                                                name="Start_Date" id="Start_Date" value="{{ date('d-m-Y') }}" autocomplete="off">
                                            <span class="input-group-text">
                                                <i class="fas fa-calendar-alt"></i> <!-- Font Awesome icon -->
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-2 row">
                                    <label class="col-sm-3 form-label">End Date:</label>
                                    <div class="col-sm-8">
                                        <div class="input-group">
                                            <input type="text" class="form-control date-picker end_date_picker"
                                                name="End_Date" id="End_Date" value="{{ date('d-m-Y') }}" autocomplete="off">
                                            <span class="input-group-text">
                                                <i class="fas fa-calendar-alt"></i> <!-- Font Awesome icon -->
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-0 row">
                                    <div class="col-sm-12">
                                        <span class="float-end">
                                            <button type="submit" class="btn btn-primary" type="button">Generate</button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection



@section('customJs')
    <!-- jQuery first -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Then Bootstrap JS (required for datepicker) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Then datepicker CSS and JS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"
        rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <script>
        $(document).ready(function () {
            // Initialize start date picker
            $('.start_date_picker').datepicker({
                format: "dd-M-yyyy",
                autoclose: true,
                todayHighlight: true,
                endDate: "today",
                orientation: "bottom"
            }).on('changeDate', function (selected) {
                var startDate = new Date(selected.date.valueOf());

                // Set end date to same as start date
                $('.end_date_picker').datepicker('setDate', startDate);

                // Set start date constraint for end date picker
                $('.end_date_picker').datepicker('setStartDate', startDate);
            });

            // Initialize end date picker
            $('.end_date_picker').datepicker({
                format: "dd-M-yyyy",
                autoclose: true,
                todayHighlight: true,
                endDate: "today",
                orientation: "bottom"
            }).on('changeDate', function (selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.start_date_picker').datepicker('setEndDate', endDate);
            });

            // Set initial constraints
            var startDate = $('.start_date_picker').datepicker('getDate');
            if (startDate) {
                $('.end_date_picker').datepicker('setStartDate', startDate);
            }

            var endDate = $('.end_date_picker').datepicker('getDate');
            if (endDate) {
                $('.start_date_picker').datepicker('setEndDate', endDate);
            }
        });
    </script>
@endsection