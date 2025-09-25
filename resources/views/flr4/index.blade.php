@extends('layouts.app')

@section('content')
    <div class="container-fluid px-5" style="max-width: -webkit-fill-available;">
        <div class="container">
            <form class="form-horizontal" method="post" action="{{ route('flr4.report') }}">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <div class="align-content-center">
                                        <h4 class="mb-0">
                                            FLR- 4
                                        </h4>
                                    </div>
                                    <button class="btn btn-light-warning border border-warning btn-sm text-dark">New
                                        Flr-4</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Start Date -->
                                <div class="mb-2 row">
                                    <label class="col-sm-3 form-label">Month:</label>
                                    <div class="col-sm-9">
                                        <select class="form-select" name="month" id="month">
                                            @foreach (range(1, 12) as $m)
                                                <option value="{{ $m }}" {{ $m == date('n') ? 'selected' : '' }}>
                                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <!-- End Date -->
                                <div class="mb-2 row">
                                    <label class="col-sm-3 form-label">Year:</label>
                                    <div class="col-sm-9">
                                        <select class="form-select" name="year" id="year">
                                            @foreach (range(date('Y'), date('Y') - 10) as $y)
                                                <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>
                                                    {{ $y }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-0 row">
                                    <div class="col-sm-12">
                                        <span class="float-end">
                                            <button class="btn btn-primary" type="submit">Generate</button>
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"
        rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
@endsection