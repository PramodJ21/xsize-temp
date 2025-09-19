@extends('layouts.app')
@section('customCss')
    <link rel="stylesheet" href="{{ asset('assets/libs/Purchase_files/jquery-ui.min.css')}} " />
    <style>
        #second td:nth-child(3),
        #second th:nth-child(3) {
            white-space: nowrap;
        }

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


        ul.ui-autocomplete {
            z-index: 1200;
        }

        /* datetime picker */
        div.ui-datepicker {
            z-index: 1200 !important;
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

        .table th,
        .table td {
            vertical-align: middle;
            padding: 8px;
        }

        .input-group-text {
            min-width: 100px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid" style="max-width: -webkit-fill-available;;">
        <div class="row">

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="col-lg-12">
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-2">Edit Sale Entry</h4>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('sale.update', $sId)  }}" enctype="multipart/form-data"
                            id="mainform" name="mainform">
                            @csrf
                            @method('PUT')

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="row ">
                                <div class="col-md-3">
                                    <div class="row">
                                        <div class="col-3 text-nowrap">ID</div>
                                        <div class="col-9"><input type="text" class="form-control form-control-sm"
                                                id="gr_id" name="gr_id" readonly="true" placeholder="Auto" autofocus=""
                                                value="{{ $sId }}">
                                        </div>
                                        <div class="col-3 text-nowrap">date</div>
                                        <div class="col-9"> <input type="text"
                                                class="form-control form-control-sm date-picker" id="gi_date" name="gi_date"
                                                value="{{ $date }}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-9 text-end">
                                    <input type="button" class="btn btn-info btn-sm" id="2" name="2" value="Cancel"
                                        onclick="location.reload();">
                                    <button type="submit" class="btn btn-success btn-sm me-2">
                                        Save
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <!-- Item Selection Section -->
                            <div class="row">
                                <div class="col-md-4">
                                    <input type="hidden" id="m_row" name="m_row" value="">
                                    <input type="hidden" id="m_id" name="m_id" value="">
                                    <input type="hidden" id="m_sid" name="m_sid" value="">
                                    <input type="hidden" id="m_type" name="m_type" value="">
                                    <input type="hidden" id="sizeName" name="sizeName" value="">
                                    <input type="hidden" id="typeName" name="typeName" value="">
                                    <input type="hidden" id="gid" name="gid" value="">

                                    <div class="border p-3 rounded">
                                        <h5 class="card-title mb-3">Item Details</h5>
                                        <div class="row mb-1 align-items-center">
                                            <div class="col-2 text-nowrap">
                                                <label for="m_name" class="form-label">Name</label>
                                            </div>
                                            <div class="col-10">
                                                <input type="text" class="form-control form-control-sm autocomplete"
                                                    id="m_name" name="m_name"
                                                    placeholder="type id or name or double click to search"
                                                    autocomplete="off" onfocus="this.select();">
                                                <small class="text-muted"></small>
                                            </div>
                                        </div>
                                        <div class="row mb-1 align-items-center">
                                            <div class="col-2 text-nowrap">
                                                <label for="m_size" class="form-label">Size</label>
                                            </div>
                                            <div class="col-10">
                                                <select class="form-select form-select-sm" id="m_size" name="m_size"
                                                    onchange="setRate();">
                                                    <option value="">Select Size</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-1 align-items-center">
                                            <div class="col-2 text-nowrap">
                                                <label class="form-label">Stock</label>
                                            </div>
                                            <div class="col-10 d-flex justify-content-between align-items-center">
                                                <div class="col-4  pe-1">
                                                    <input type="text" class="form-control  form-control-sm" id="m_stock"
                                                        name="m_stock" value=""
                                                        onfocus="document.getElementById('m_sqty').focus();" readonly="">
                                                </div>
                                                <div class="col-4  pe-1">
                                                    <select class="form-control  form-control-sm" id="ulist" name="ulist"
                                                        onchange="convertQty();">
                                                    </select>
                                                </div>
                                                <div class="col-4  "><a class="btn btn-sm btn-danger w-100 text-nowrap"
                                                        href="javascript: showHistory();">Stock History</a></div>
                                            </div>
                                        </div>

                                        <div class="row mb-1 align-items-center">
                                            <div class="col-2 text-nowrap">
                                                <label for="m_rate" class="form-label">Rate</label>
                                            </div>
                                            <div class="col-10">
                                                <input type="text" class="form-control form-control-sm" id="m_rate"
                                                    name="m_rate" readonly>
                                            </div>
                                        </div>

                                        <div class="row mb-1">
                                            <div class="col-2 text-nowrap">
                                                <label for="m_fqty" class="form-label">Free Qty</label>
                                            </div>
                                            <div class="col-10">
                                                <input type="text" class="form-control form-control-sm" id="m_fqty"
                                                    name="m_fqty" placeholder="" onfocus="this.select();">
                                                <small class="text-muted">( e.g. 2 bottles & 5 pegs as 2.05 )</small>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-2 text-nowrap">
                                                <label for="m_rate" class="form-label">Sale Qty</label>
                                            </div>
                                            <div class="col-10">
                                                <input type="text" class="form-control form-control-sm" id="m_sqty"
                                                    name="m_sqty" onfocus="this.select();"
                                                    onkeyup="addRecordOnEnter(event);">
                                                <small class="text-muted">( e.g. 2 bottles & 5 pegs as 2.05 )</small>

                                            </div>
                                        </div>

                                        <input type="hidden" id="m_runit" name="m_runit" value="">
                                        <input type="hidden" id="m_iunit" name="m_iunit" value="">
                                        <input type="hidden" id="m_rrate" name="m_rrate" value="">
                                        <input type="hidden" id="m_irate" name="m_irate" value="">
                                        <input type="hidden" id="m_gru" name="m_gru" value="">
                                        <input type="hidden" id="m_giu" name="m_giu" value="">
                                        <input type="hidden" id="m_cstock" name="m_cstock" value="">
                                        <input type="hidden" id="m_type" name="m_type" value="">

                                        <div class="d-flex justify-content-around mt-4">
                                            {{--
                                            <button type="button" class="btn btn-sm btn-primary" style="width: 20%;"
                                                id="m_btn1" onclick="addItem()" disabled="">
                                                Add
                                            </button>
                                            --}}
                                            <button type="button" class="btn btn-sm btn-info" style="width: 20%;"
                                                id="m_btn2" onclick="modifyItem()" disabled="">
                                                Modify
                                            </button>
                                            <button type="button" class="btn btn-sm btn-warning" style="width: 20%;"
                                                id="m_btn3" onclick="deleteItem()" disabled="">
                                                Delete
                                            </button>
                                            <button type="button" class="btn btn-sm btn-secondary" style="width: 20%;"
                                                id="m_btn4" onclick="abortme()" disabled="">
                                                Abort
                                            </button>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="border p-3 rounded">
                                        <h5 class="card-title mb-3">Sale Summary</h5>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text py-1">Total Items:</span>
                                                    <input class="form-control form-control-sm py-1" type="text"
                                                        id="totitem" name="totitem" value="0" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="input-group">
                                                    <span class="input-group-text py-1">Total Amount:</span>
                                                    <input class="form-control form-control-sm py-1" type="text" id="totamt"
                                                        name="totamt" value="0" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover" id="second">
                                                <thead class="table-primary">
                                                    <tr>
                                                        <th width="5%">#</th>
                                                        <th width="30%">Item</th>
                                                        <th width="15%">Size</th>
                                                        <th width="10%">Rate</th>
                                                        <th width="10%">Free Qty</th>
                                                        <th width="10%">Sale Qty</th>
                                                        <th width="10%">Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Items will be added dynamically here -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="postdata">
                                <input type="hidden" name="i_id" value="">
                                <input type="hidden" name="i_qty" value="">
                            </div>
                            <input type="hidden" id="today" name="today" value="{{ now() }}">
                            <input type="hidden" id="rq_id" name="rq_id" value="">
                            <input type="hidden" id="dryday" name="dryday" value="">
                            <input type="hidden" id="usrid" name="usrid" value="{{ auth()->user()->id }}">
                            <input type="hidden" id="data4company" name="data4company" value="257">
                            <input type="hidden" id="hotelId" name="hotelId" value="{{ session('hotelId') }}">
                            <input type="hidden" id="entry_type" name="entry_type" value="edit">
                            <input type="hidden" id="lastSaleDate" name="lastSaleDate" value="{{ $lastSaleDate }}">
                            <input type="hidden" id="QCO" name="QCO" value="">

                            <div class="modal fade" id="myModal" data-bs-backdrop="static" data-bs-keyboard="false"
                                tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="myModalLabel">Items Add</h5>
                                            {{--
                                            <button type='button' class='btn-close' data-bs-dismiss='modal'
                                                aria-label='Close'></button>
                                            --}}
                                            <button class="btn btn-sm btn-danger btn-abort" type="button"
                                                onclick="resetModal();">Close</button>
                                        </div>
                                        <div class="modal-body">
                                        </div>
                                        <div class="modal-footer">
                                            {{--
                                            <button class='btn btn-sm btn-danger' type='button'
                                                data-bs-dismiss='modal'>Close</button>
                                            --}}
                                            <button class="btn btn-sm btn-warning add-by-modal" type="button">Add</button>
                                        </div>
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

    <script src="{{ asset('assets/libs/Sale_files/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/libs/Sale_files/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/sale.js') }}"></script>
    <script>
        const EditDate = parseInt(" <?= $Edit_Days ?? 0 ?>"); </script>
    <script>

        function focusFindStr() {
            document.getElementById('findstr').focus();
        }
        function checkEnter(e, myform) {
            var keycode;
            if (window.event) {
                keycode = window.event.keyCode;
            } else if (e) {
                keycode = e.which
            } else {
                return true;
            }
            if (keycode == 13) {
                document.getElementById('2').value = 'Search';
                document.getElementById('2').click();
            }
        }
        function checkLength(x, y) {
            if (y.length == x.maxLength) {
                alert('No more character allowed. Maximum length reached...!!!');
                return false;
            }
        }
        function setFocus() {
            if (document.getElementById('focusField')) {
                var focusField = document.getElementById('focusField').value;
                document.getElementById(focusField).focus();
            }
        }
        // function checkData() {
        //     document.getElementById('QCO').value = 'PASSED';
        //     return 'pass';
        // }
    </script>

@endsection