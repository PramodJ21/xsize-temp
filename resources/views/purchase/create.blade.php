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
    <div class="container-fluid" style="max-width: -webkit-fill-available;" onload="setFocus();">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-2">Add New Purchase Entry</h4>
                        </div>
                        <form id="mainform" name="mainform" method="post" action="{{ route('purchase.store') }}"
                            enctype="multipart/form-data" onsubmit="return (checkData()==&#39;pass&#39;);">
                            <!-- <form id="mainform" name="mainform" method="post" enctype=" multipart/form-data"> -->
                            @csrf
                            <div class="row ">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-3 text-nowrap">ID</div>
                                                <div class="col-9"><input type="text" class="form-control form-control-sm"
                                                        id="gr_id" name="gr_id" readonly="" placeholder="Auto" autofocus="">
                                                </div>
                                                <div class="col-3 text-nowrap">Supplier</div>
                                                <div class="col-9"><input type="text"
                                                        class="form-control form-control-sm autocomplete ui-autocomplete-input"
                                                        id="s_coname" name="s_coname" value="Direct"
                                                        onfocus="this.select();" autocomplete="off"
                                                        ondblclick="fetchSupplier('Supp_Id', 's_coname');">
                                                    <input type="text" class="form-control form-control-sm" id="Supp_Id"
                                                        name="Supp_Id" value="1" hidden="1">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-3 text-nowrap">TP Date</div>
                                                <div class="col-9"><input class="form-control form-control-sm date-picker"
                                                        type="text" id="gr_date" name="gr_date" value="" readonly=""></div>
                                                <div class="col-3 text-nowrap">TP No</div>
                                                <div class="col-9"><input class="form-control form-control-sm" type="text"
                                                        id="gr_tpno" name="gr_tpno" value="" autocomplete="off"
                                                        onfocus="this.select();"></div>
                                                </dl>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <input type="button" class="btn btn-info btn-sm" id="2" name="2" value="Cancel"
                                        onclick="location.reload();">
                                    <input type="submit" class="btn btn-success btn-sm" id="2" name="2" value="Save">
                                    <input type="hidden" id="entry_type" name="entry_type" value="new">
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="border p-3 rounded">
                                        <h5 class="card-title mb-3">Item Details</h5>
                                        <div class="row mb-1 align-items-center">
                                            <div class="col-3">
                                                <label for="m_name" class="form-label">Item Name</label>
                                            </div>
                                            <div class="col-9">
                                                <input type="hidden" id="m_row" name="m_row" value="">
                                                <input type="hidden" id="m_id" name="m_id" value="">
                                                <input type="hidden" id="m_sid" name="m_sid" value="">
                                                <input type="hidden" id="m_type" name="m_type" value="">
                                                <input type="hidden" id="typeName" name="typeName" value="">
                                                <input type="text" class="form-control  form-control-sm autocomplete"
                                                    id="m_name" name="m_name" value="" onfocus="this.select();"
                                                    autocomplete="off" ondblclick="fetchItem();"
                                                    placeholder="type id or name or double click to search">
                                                <small class="text-muted"></small>
                                            </div>
                                        </div>

                                        <div class="row mb-1 align-items-center">
                                            <div class="col-3">
                                                <label for="m_size" class="form-label">Size</label>
                                            </div>
                                            <div class="col-9">
                                                <select class="form-select form-select-sm" id="m_size" name="m_size"
                                                    onchange="setRate();">
                                                    <option value="">Select Size</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mb-1 align-items-center">
                                            <div class="col-3">
                                                <label class="form-label">batchNo</label>
                                            </div>
                                            <div class="col-9">
                                                <div class="input-group">
                                                    <input type="text" class="form-control form-control-sm" id="m_batchNo"
                                                        name="m_batchNo" readonly>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="row mb-1 align-items-center">
                                            <div class="col-3">
                                                <label for="mfg" class="form-label">Mfg. M / Y</label>
                                            </div>
                                            <div class="col-9">
                                                <input type="text" class="form-control form-control-sm" id="mfg" name="mfg"
                                                    readonly>
                                            </div>
                                        </div>
                                        <div class="row mb-1 align-items-center">
                                            <div class="col-3">
                                                <label class="form-label">Rate</label>
                                            </div>
                                            <div class="col-9">
                                                <div class="input-group">
                                                    <input type="text" class="form-control form-control-sm" id="m_rate"
                                                        name="m_rate" value="" onfocus="this.select();">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row align-items-center">
                                            <div class="col-3">
                                                <label for="m_rqty" class="form-label"> Qty</label>
                                            </div>
                                            <div class="col-9">
                                                <input type="text" class="form-control form-control-sm" id="m_rqty"
                                                    name="m_rqty" placeholder="" onfocus="this.select();"
                                                    onkeyup="addRecordOnEnter(event);">
                                            </div>
                                        </div>



                                        <div class="d-flex justify-content-around mt-4">
                                            <button type="button" class="btn btn-sm btn-primary" style="width: 20%;"
                                                id="m_btn1" onclick="addItem()" disabled>
                                                Add
                                            </button>
                                            <button type="button" class="btn btn-sm btn-info" style="width: 20%;"
                                                id="m_btn2" onclick="modifyItem()" disabled>
                                                Modify
                                            </button>
                                            <button type="button" class="btn btn-sm btn-warning" style="width: 20%;"
                                                id="m_btn3" onclick="deleteItem()" disabled>
                                                Delete
                                            </button>
                                            <button type="button" class="btn btn-sm btn-secondary" style="width: 20%;"
                                                id="m_btn4" onclick="abortMe()" disabled>
                                                Abort
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="border p-3 rounded">
                                        <h5 class="card-title mb-3">Purchase Summary</h5>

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
                                                        <th width="5%" class="text-nowrap">SR NO</th>
                                                        <th width="30%" class="text-nowrap">ITEM</th>
                                                        <th width="15%" class="text-nowrap">SIZE</th>
                                                        <th width="10%" class="text-nowrap">BATCH</th>
                                                        <th width="10%" class="text-nowrap">MFG</th>
                                                        <th width="10%" class="text-nowrap">RATE</th>
                                                        <th width="10%" class="text-nowrap">QTY</th>
                                                        <th width="10%" class="text-nowrap">TOTAL</th>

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
                            <div id="postdata">&nbsp;</div>
                            <!-- <input type="hidden" id="s_id" name="s_id" value="1"> -->
                            <input type="hidden" id="today" name="today" value="{{ now() }}">
                            <input type="hidden" id="dryday" name="dryday" value="">
                            <input type="hidden" id="usrid" name="usrid" value="{{ auth()->user()->id }}">
                            <input type="hidden" id="data4company" name="data4company" value="">
                            <input type="hidden" id="hotelId" name="hotelId" value="{{ session('hotelId') }}">
                            <input type="hidden" id="lastPurchaseDate" name="lastPurchaseDate"
                                value="{{ $lastPurchaseDate }}">
                            <input type="hidden" id="finyear" name="finyear" value="24">
                            <input type="hidden" id="QCO" name="QCO" value="pass">



                            {{-- model --}}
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

    <script src="{{ asset('assets/libs/Purchase_files/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/purchase.js') }}"></script>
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