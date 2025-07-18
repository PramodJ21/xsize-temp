@extends('layouts.app')

@section('content')
<div class="container-fluid" style="max-width: -webkit-fill-available;;">
    <div class="row">



        <div class="col-lg-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-2">Add New purchase Entry</h4>

            </div>
        </div>



        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="" id="purchaseForm">
                        @csrf

                        <!-- Basic Information Section -->
                        <div class="row ">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-6">
                                        <dl class="row">
                                            <dt class="col-2">ID</dt>
                                            <dd class="col-10"><input type="text" class="form-control form-control-sm" id="gr_id" name="gr_id" readonly="" placeholder="Auto" autofocus=""></dd>
                                            <dt class="col-2">Supplier</dt>
                                            <dd class="col-10"><input type="text" class="form-control form-control-sm autocomplete ui-autocomplete-input" id="s_coname" name="s_coname" value="Direct" onfocus="this.select();" autocomplete="off" ondblclick="fetchSupplier('s_id', 's_coname');">
                                                <input type="text" class="form-control form-control-sm" id="Supp_Id" name="Supp_Id" value="" hidden="">
                                            </dd>
                                        </dl>
                                    </div>
                                    <div class="col-md-6">
                                        <dl class="row">
                                            <dt class="col-2">TP Date</dt>
                                            <dd class="col-10"><input class="form-control form-control-sm date-picker" type="text" id="gr_date" name="gr_date" value="" readonly=""></dd>
                                            <dt class="col-2">TP No</dt>
                                            <dd class="col-10"><input class="form-control form-control-sm" type="text" id="gr_tpno" name="gr_tpno" value="" autocomplete="off" onfocus="this.select();"></dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 text-end">
                                <button type="submit" class="btn btn-success btn-sm me-2">
                                    Submit
                                </button>

                            </div>
                        </div>

                        <hr>

                        <!-- Item Selection Section -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="border p-3 rounded">
                                    <h5 class="card-title mb-3">Item Details</h5>

                                    <div class="row mb-1 align-items-center">
                                        <div class="col-3">
                                            <label for="m_name" class="form-label">Item Name</label>
                                        </div>
                                        <div class="col-9">
                                            <input type="text" class="form-control form-control-sm autocomplete" id="m_name" name="m_name"
                                                placeholder="" autocomplete="off" onfocus="this.select();">
                                            <small class="text-muted"></small>
                                        </div>
                                    </div>

                                    <div class="row mb-1 align-items-center">
                                        <div class="col-3">
                                            <label for="m_size" class="form-label">Size</label>
                                        </div>
                                        <div class="col-9">
                                            <select class="form-select form-select-sm" id="m_size" name="m_size" onchange="setRate();">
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
                                                <input type="text" class="form-control form-control-sm" id="m_batchNo" name="m_batchNo" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-1 align-items-center">
                                        <div class="col-3">
                                            <label for="mfg" class="form-label">Mfg. M / Y</label>
                                        </div>
                                        <div class="col-9">
                                            <input type="text" class="form-control form-control-sm" id="mfg" name="mfg" readonly>
                                        </div>
                                    </div>

                                    <div class="row align-items-center">
                                        <div class="col-3">
                                            <label for="m_sqty" class="form-label"> Qty</label>
                                        </div>
                                        <div class="col-9">
                                            <input type="text" class="form-control form-control-sm" id="m_sqty" name="m_sqty"
                                                placeholder=""
                                                onfocus="this.select();" onkeyup="addRecordOnEnter(event);">
                                        </div>
                                    </div>



                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-sm btn-warning text-dark" id="m_btn1" onclick="addItem()" disabled>
                                            Add
                                        </button>
                                        <button type="button" class="btn btn-sm btn-warning text-dark" id="m_btn2" onclick="modifyItem()" disabled>
                                            Modify
                                        </button>
                                        <button type="button" class="btn btn-sm btn-warning text-dark" id="m_btn3" onclick="deleteItem()" disabled>
                                            Delete
                                        </button>
                                        <button type="button" class="btn btn-sm btn-warning text-dark" id="m_btn3" onclick="()" disabled>
                                            Abort
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="border p-3 rounded">
                                    <h5 class="card-title mb-3">purchase Summary</h5>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text py-1">Total Items:</span>
                                                <input class="form-control form-control-sm py-1" type="text" id="totitem" name="totitem" value="0" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <span class="input-group-text py-1">Total Amount:</span>
                                                <input class="form-control form-control-sm py-1" type="text" id="totamt" name="totamt" value="0" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover" id="purchaseTable">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th width="5%">#</th>
                                                    <th width="30%">Item</th>
                                                    <th width="15%">Size</th>
                                                    <th width="10%">Rate</th>
                                                    <th width="10%">Free Qty</th>
                                                    <th width="10%">purchase Qty</th>
                                                    <th width="10%">Total</th>
                                                    <th width="10%">Action</th>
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

                    </form>
                </div>
            </div>
        </div>



    </div>

</div>
@endsection

@push('styles')
<style>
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
    }

    .input-group-text {
        min-width: 100px;
    }
</style>
@endpush

@push('scripts')

@endpush