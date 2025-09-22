@extends('layouts.app')
@section('customCss')
    <link rel="stylesheet" href="{{ asset('assets/libs/Purchase_files/jquery-ui.min.css')}} " />
    <style>
        .ui-datepicker .ui-state-highlight {
            border: 1px solid #5d87ff !important;
            background: #cce0ff !important;
            color: #000 !important;
            height: auto !important;
            margin-bottom: 0 !important;
            border-radius: 0% !important;
            box-shadow: none !important;
            animation: none !important;
        }

        .autocomplete {
            position: relative;
        }

        .autocomplete-items {
            position: absolute;
            border: 1px solid #d4d4d4;
            border-bottom: none;
            border-top: none;
            z-index: 99;
            top: 100%;
            left: 0;
            right: 0;
        }

        .autocomplete-items div {
            padding: 10px;
            cursor: pointer;
            background-color: #fff;
            border-bottom: 1px solid #d4d4d4;
        }

        .autocomplete-items div:hover {
            background-color: #e9e9e9;
        }

        .autocomplete-active {
            background-color: DodgerBlue !important;
            color: #ffffff;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid" style="max-width: -webkit-fill-available;" onload="setFocus();">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Sale Bulk Upload</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-2 row">
                                    <label class="col-sm-4 align-self-center mb-0 form-label text-nowrap">Download
                                        sample:</label>
                                    <div class="col-sm-8">
                                        <div class="input-group">
                                            <input type="text"
                                                class="form-control form-control-sm date-picker start_date_picker"
                                                name="saleDate" id="saleDate" autocomplete="off"
                                                value="{{ date('d-M-y') }}">
                                            <span class="input-group-text">
                                                <i class="fas fa-calendar-alt"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-0 row ">
                                    <div class="col-sm-12 align-self-center">
                                        <span class="float-end">
                                            <button class="btn btn-primary" id="downloadBtn">Download</button>
                                            <div id="loading" style="display:none;">Generating Excel file...</div>

                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <form id="uploadForm" name="mainform" method="post" action="{{ route('sale.store') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-2 row">
                                        <label class="col-sm-3 align-self-center mb-0 form-label">Date:</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <input type="text"
                                                    class="form-control form-control-sm date-picker start_date_picker"
                                                    id="date" autocomplete="off" value="{{ date('d-M-y') }}">
                                                <span class="input-group-text">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-2 row ">
                                        <label class="col-sm-3 align-self-center mb-0 form-label text-nowrap">Upload
                                            Excel:</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <input type="file" class="form-control form-control-sm" name="excelFile"
                                                    id="excelFile" accept=".xls,.xlsx" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-0 row ">
                                        <div class="col-sm-12 align-self-center">
                                            <span class="float-end">
                                                <button class="btn btn-primary" type="submit">Generate</button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-8">
                        <form id="submitForm" method="post" action="{{ route('sale.store') }}">
                            @csrf
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="card-title mb-0">Upload Preview</h5>
                                        <div class="d-flex gap-2 align-items-center">
                                            <button type="button" class="btn btn-sm d-flex bg-primary-subtle text-primary">
                                                Found
                                                <span class="badge ms-2 text-bg-primary" id="foundCount">0</span>
                                            </button>
                                            <button type="button" class="btn btn-sm d-flex bg-danger-subtle text-danger">
                                                Not Found
                                                <span class="badge ms-2 text-bg-danger" id="notFoundCount">0</span>
                                            </button>
                                            <span>|</span>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="window.location.reload()">Cancel</button>
                                            <button type="submit" class="btn btn-sm btn-primary"
                                                id="submitbtn">Submit</button>
                                        </div>
                                    </div>
                                    <span class="text-danger">
                                        <strong>Note:</strong> If sale quantity is zero, then this item will not be
                                        processed further.
                                    </span>

                                    <hr>
                                    <input type="hidden" name="totitem" id="totitem" value="">
                                    <input type="hidden" name="gi_date" value="" id="gi_date">
                                    <input type="hidden" name="totamt" value="" id="totamt">
                                    <input type="hidden" name="hotelId" value="{{ session('hotelId') }}">


                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover" id="second">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>Item Name</th>
                                                    <th>SCM Code</th>
                                                    <th>Stock Qty</th>
                                                    <th>Sale Qty</th>
                                                    <th>Size</th>
                                                    <th>is Found</th>
                                                </tr>
                                            </thead>
                                            <tbody id="previewBody"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('customJs')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css"
        rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="{{ asset('assets/libs/Purchase_files/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/bulk-S.js') }}"></script>
@endsection