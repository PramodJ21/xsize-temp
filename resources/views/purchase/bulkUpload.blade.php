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
                            <h4 class="mb-0">Purchase Bulk Upload</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <form id="uploadForm" name="mainform" method="post" action="{{ route('purchase.store') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-2 row">
                                        <label class="col-sm-3 align-self-center mb-0 form-label">TP Date:</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <input type="text"
                                                    class="form-control form-control-sm date-picker start_date_picker"
                                                    name="tp_date" id="tp_date" autocomplete="off">
                                                <span class="input-group-text">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- End Date -->
                                    <div class="mb-2 row ">
                                        <label class="col-sm-3 align-self-center mb-0 form-label">TP No:</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <input type="text" class="form-control form-control-sm" name="tp_No"
                                                    id="tp_No" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-2 row ">
                                        <label class="col-sm-3 align-self-center mb-0 form-label">Supplier:</label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <input type="text" class="form-control form-control-sm autocomplete"
                                                    id="s_coname" name="s_coname" value="Direct" onfocus="this.select();"
                                                    autocomplete="off"
                                                    ondblclick="fetchSupplier(&#39;s_id&#39;, &#39;s_coname&#39;);">
                                                <input type="text" class="form-control form-control-sm" id="Supp_Id"
                                                    name="Supp_Id" value="1" hidden>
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
                        <form id="submitForm" method="post" action="{{ route('purchase.store') }}">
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

                                    <hr>
                                    <input type="hidden" name="totitem" id="totitem" value="">
                                    <input type="hidden" name="gr_date" value="" id="gr_date">
                                    <input type="hidden" name="gr_tpno" value="" id="gr_tpno">
                                    <input type="hidden" name="s_coname" value="Direct" id="s_coname">
                                    <input type="hidden" name="Supp_Id" value="1" id="suppid">
                                    <input type="hidden" name="totamt" value="" id="totamt">
                                    <input type="hidden" name="hotelId" value="{{ session('hotelId') }}">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover" id="second">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>Sr No</th>
                                                    <th>Item Name</th>
                                                    <th>SCM Code</th>
                                                    <th>Mfg</th>
                                                    <th>batchNo</th>
                                                    <th>totalBottle</th>
                                                    <th>Status</th>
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
    <script src="{{ asset('assets/libs/Purchase_files/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/bulk-P.js') }}"></script>
@endsection