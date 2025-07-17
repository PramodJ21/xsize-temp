@extends('layouts.app')

@section('content')
<div class="container-fluid" >
    <div class="row">



        <div class="col-lg-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Add New Sale Entry</h4>

            </div>
        </div>



        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="" id="saleForm">
                        @csrf

                        <!-- Basic Information Section -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="gi_date" class="form-label">Date</label>
                                    <input type="text" class="form-control form-control-sm date-picker" id="gi_date" name="gi_date" value="{{ date('Y-m-d') }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6 text-end">
                                <button type="submit" class="btn btn-success me-2">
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


                                    <div class="mb-3">
                                        <label for="m_name" class="form-label">Item Name</label>
                                        <input type="text" class="form-control form-control-sm autocomplete" id="m_name" name="m_name"
                                            placeholder=""
                                            autocomplete="off" onfocus="this.select();">
                                        <small class="text-muted"></small>
                                    </div>

                                    <div class="mb-3">
                                        <label for="m_size" class="form-label">Size</label>
                                        <select class="form-select form-select-sm" id="m_size" name="m_size" onchange="setRate();">
                                            <option value="">Select Size</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Stock</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control form-control-sm" id="m_stock" name="m_stock" readonly>

                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="m_rate" class="form-label">Rate</label>
                                        <input type="text" class="form-control form-control-sm" id="m_rate" name="m_rate" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label for="m_fqty" class="form-label">Free Qty</label>
                                        <input type="text" class="form-control form-control-sm" id="m_fqty" name="m_fqty"
                                            placeholder="e.g. 2 bottles & 5 pegs as 2.05"
                                            onfocus="this.select();">
                                    </div>

                                    <div class="mb-3">
                                        <label for="m_sqty" class="form-label">Sale Qty</label>
                                        <input type="text" class="form-control form-control-sm" id="m_sqty" name="m_sqty"
                                            placeholder="e.g. 2 bottles & 5 pegs as 2.05"
                                            onfocus="this.select();" onkeyup="addRecordOnEnter(event);">
                                    </div>

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-warning" id="m_btn1" onclick="addItem()" disabled>
                                            Add
                                        </button>
                                        <button type="button" class="btn btn-info" id="m_btn2" onclick="modifyItem()" disabled>
                                            Modify
                                        </button>
                                        <button type="button" class="btn btn-danger" id="m_btn3" onclick="deleteItem()" disabled>
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="border p-3 rounded">
                                    <h5 class="card-title mb-3">Sale Summary</h5>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <span class="input-group-text">Total Items:</span>
                                                <input class="form-control form-control-sm" type="text" id="totitem" name="totitem" value="0" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-group">
                                                <span class="input-group-text">Total Amount:</span>
                                                <input class="form-control form-control-sm" type="text" id="totamt" name="totamt" value="0" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover" id="saleTable">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th width="5%">#</th>
                                                    <th width="30%">Item</th>
                                                    <th width="15%">Size</th>
                                                    <th width="10%">Rate</th>
                                                    <th width="10%">Free Qty</th>
                                                    <th width="10%">Sale Qty</th>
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