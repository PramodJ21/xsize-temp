@extends('layouts.app')
@section('customCss')
    <style>
        .bg-hover:hover {
            background-color: rgba(var(--bs-light-primary-rgb), 1) !important;
        }
    </style>

@endsection
@section('content')
    <div class="container-fluid px-5 " style="max-width: fit-content">
        <div class="row">

            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-2 col-sm-4 ">
                        <div class="card">
                            <div class="card-body pb-0 mb-xxl-4 pb-1">
                                <p class="mb-1 fs-3">Admins</p>
                                <h4 class="fw-semibold fs-7">36,358</h4>
                                <div class="d-flex align-items-center mb-3">
                                    <span
                                        class="me-2 rounded-circle bg-light-danger round-20 d-flex align-items-center justify-content-center">
                                        <i class="ti ti-arrow-down-right text-danger"></i>
                                    </span>
                                    <p class="text-dark fs-3 mb-0">+9%</p>
                                </div>
                            </div>
                            <div id="customers"></div>
                        </div>
                    </div>
                    <!-- Projects -->
                    <div class="col-lg-2 col-sm-4 ">
                        <div class="card">
                            <div class="card-body">
                                <p class="mb-1 fs-3">Projects</p>
                                <h4 class="fw-semibold fs-7">78,298</h4>
                                <div class="d-flex align-items-center mb-3">
                                    <span
                                        class="me-1 rounded-circle bg-light-success round-20 d-flex align-items-center justify-content-center">
                                        <i class="ti ti-arrow-up-left text-success"></i>
                                    </span>
                                    <p class="text-dark fs-3 mb-0">+9%</p>
                                </div>
                                <div id="projects"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Ganaral -->
        <div class="col-lg-3 ">
            <div class="card w-100">
                <div class="card-header d-flex justify-content-center">
                    <h4 class="mb-0">Ganaral</h4>
                </div>
                <div class="card-body">
                    <ul>
                        <!-- <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                                <a href="javascript:void(0)" class="">
                                                    <div class="w-75 d-inline-block v-middle">
                                                        <h6 class="mb-1 fw-semibold">Daily Submit</h6>
                                                    </div>
                                                </a>
                                            </li>
                                            <hr class="m-1"> -->
                        <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                            <a href="{{ route('purchase.index') }}" class="">
                                <div class="w-75 d-inline-block v-middle">
                                    <h6 class="mb-1 fw-semibold">Purchase</h6>
                                </div>
                            </a>
                        </li>
                        <hr class="m-1">
                        <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                            <a href="{{ route('sale.index') }}" class="">
                                <div class="w-75 d-inline-block v-middle">
                                    <h6 class="mb-1 fw-semibold">Sale</h6>
                                </div>
                            </a>
                        </li>
                        <hr class="m-1">
                        <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                            <a href="javascript:void(0)" class="">
                                <div class="w-75 d-inline-block v-middle">
                                    <h6 class="mb-1 fw-semibold">Bill</h6>
                                </div>
                            </a>
                        </li>
                        <hr class="m-1">
                        <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                            <a href="javascript:void(0)" class="">
                                <div class="w-75 d-inline-block v-middle">
                                    <h6 class="mb-1 fw-semibold">Bulk TP Uploads</h6>
                                </div>
                            </a>
                        </li>
                        <hr class="m-1">
                        <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                            <a href="javascript:void(0)" class="">
                                <div class="w-75 d-inline-block v-middle">
                                    <h6 class="mb-1 fw-semibold">Bulk Sale Uploads</h6>
                                </div>
                            </a>
                        </li>
                        <hr class="m-1">
                    </ul>
                </div>
            </div>
        </div>
        <!-- Report -->
        <div class="col-lg-6 ">
            <div class="card w-100">
                <div class="card-header d-flex justify-content-center">
                    <h4 class="mb-0">Reports</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <ul>
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="{{ route('flr3a.index') }}" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">FLR - 3A</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">FLR - 3 (Chatai)</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">FLR - 4</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">FLR - 5</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">FLR - 6</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">TP Analysis</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">

                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">Retail Sale (Bulk Ltr)</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">

                            </ul>
                        </div>
                        <div class="col-lg-6">
                            <ul>
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">Daily Sale (Bulk Ltr)</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">Daily Sale</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">Purchase & Sale</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">Country Liquor (Brand)</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">Country Liquor (Chatai)</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">Country Liquor (TP Analysis)</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">Country Liquor (Statement)</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                                <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                    <a href="javascript:void(0)" class="">
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold">Dry Days</h6>
                                        </div>
                                    </a>
                                </li>
                                <hr class="m-1">
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul>
                            <!-- <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                                            <a href="javascript:void(0)" class="">
                                                                <div class="w-75 d-inline-block v-middle">
                                                                    <h6 class="mb-1 fw-semibold">Daily Submit</h6>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        <hr class="m-1"> -->
                            <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                <a href="javascript:void(0)" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Purchase</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                <a href="{{ route('sale.index') }}" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Sale</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                <a href="javascript:void(0)" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Bill</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                <a href="javascript:void(0)" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Bulk TP Uploads</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                <a href="javascript:void(0)" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Bulk Sale Uploads</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Report -->
            <div class="col-lg-6 ">
                <div class="card w-100">
                    <div class="card-header d-flex justify-content-center">
                        <h4 class="mb-0">Reports</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <ul>
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">FLR - 3A</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">FLR - 3 (Chatai)</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">FLR - 4</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">FLR - 5</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">FLR - 6</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">TP Analysis</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">

                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">Retail Sale (Bulk Ltr)</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">

                                </ul>
                            </div>
                            <div class="col-lg-6">
                                <ul>
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">Daily Sale (Bulk Ltr)</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">Daily Sale</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">Purchase & Sale</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">Country Liquor (Brand)</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">Country Liquor (Chatai)</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">Country Liquor (TP Analysis)</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">Country Liquor (Statement)</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                    <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                        <a href="javascript:void(0)" class="">
                                            <div class="w-75 d-inline-block v-middle">
                                                <h6 class="mb-1 fw-semibold">Dry Days</h6>
                                            </div>
                                        </a>
                                    </li>
                                    <hr class="m-1">
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- setup -->
            <div class="col-lg-3 ">
                <div class="card w-100">
                    <div class="card-header d-flex justify-content-center">
                        <h4 class="mb-0">Setup</h4>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li class="bg-hover py-2 px-4 d-flex align-items-center dropdown-item">
                                <a href="{{ route('globalItem.index') }}" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Global Item List</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                <a href="{{ route('myItemList.index') }}" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">My Item List</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                <a href="javascript:void(0)" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Change Company</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                <a href="javascript:void(0)" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Change Password</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                <a href="javascript:void(0)" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">User Activities</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                <a href="javascript:void(0)" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Supplier</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                <a href="javascript:void(0)" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Permit Holder List</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                        </ul>
                    </div>
                </div>
            </div>
            <!-- bulk uploads -->
            <!-- <div class="col-lg-3 ">
                                            <div class="card w-100">
                                                <div class="card-header d-flex justify-content-center">
                                                    <h4 class="mb-0">Bulk Uploads</h4>
                                                </div>
                                                <div class="card-body">
                                                    <ul>
                                                        <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                                            <a href="javascript:void(0)" class="">
                                                                <div class="w-75 d-inline-block v-middle">
                                                                    <h6 class="mb-1 fw-semibold">Roman Joined the Team!</h6>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        <hr class="m-1">
                                                        <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                                            <a href="javascript:void(0)" class="">
                                                                <div class="w-75 d-inline-block v-middle">
                                                                    <h6 class="mb-1 fw-semibold">New message</h6>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        <hr class="m-1">
                                                        <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                                            <a href="javascript:void(0)" class="">
                                                                <div class="w-75 d-inline-block v-middle">
                                                                    <h6 class="mb-1 fw-semibold">Bianca sent payment</h6>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        <hr class="m-1">
                                                        <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                                            <a href="javascript:void(0)" class="">
                                                                <div class="w-75 d-inline-block v-middle">
                                                                    <h6 class="mb-1 fw-semibold">Jolly completed tasks</h6>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        <hr class="m-1">
                                                        <li class="bg-hover py-2 px-4  d-flex align-items-center dropdown-item">
                                                            <a href="javascript:void(0)" class="">
                                                                <div class="w-75 d-inline-block v-middle">
                                                                    <h6 class="mb-1 fw-semibold">John received payment</h6>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        <hr class="m-1">
                                                    </ul>
                                                </div>
                                            </div>
                                        </div> -->
            <!-- Project -->

            <!-- Selling Products -->
            <div class="col-lg-3 d-flex align-items-strech">
                <div class="card bg-primary border-0 w-100">
                    <div class="card-body pb-0">
                        <h5 class="fw-semibold mb-1 text-white card-title"> Best Selling Products </h5>
                        <p class="fs-3 mb-3 text-white">Overview 2023</p>
                    </div>
                    <div class="card mx-2 mb-2 mt-n2">
                        <div class="card-body">
                            <div class="mb-7 pb-1">
                                <div class="d-flex justify-content-between align-items-center mb-6">
                                    <div>
                                        <h6 class="mb-1 fs-4 fw-semibold">MaterialPro</h6>
                                        <p class="fs-3 mb-0">$23,568</p>
                                    </div>
                                    <div>
                                        <span class="badge bg-light-primary text-primary fw-semibold fs-3">55%</span>
                                    </div>
                                </div>
                                <div class="progress bg-light-primary" style="height: 4px;">
                                    <div class="progress-bar w-50" role="progressbar" aria-valuenow="75" aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-6">
                                    <div>
                                        <h6 class="mb-1 fs-4 fw-semibold">Flexy Admin</h6>
                                        <p class="fs-3 mb-0">$23,568</p>
                                    </div>
                                    <div>
                                        <span class="badge bg-light-secondary text-secondary fw-bold fs-3">20%</span>
                                    </div>
                                </div>
                                <div class="progress bg-light-secondary" style="height: 4px;">
                                    <div class="progress-bar bg-secondary w-25" role="progressbar" aria-valuenow="75"
                                        aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Selling Products -->
            <div class="col-lg-3 d-flex align-items-strech">
                <div class="card w-100">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold">Weekly Stats</h5>
                        <p class="card-subtitle mb-0">Average sales</p>
                        <div id="stats" class="my-4"></div>
                        <div class="position-relative">
                            <div class="d-flex align-items-center justify-content-between mb-7">
                                <div class="d-flex">
                                    <div
                                        class="p-6 bg-light-primary rounded me-6 d-flex align-items-center justify-content-center">
                                        <i class="ti ti-grid-dots text-primary fs-6"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fs-4 fw-semibold">Top Sales</h6>
                                        <p class="fs-3 mb-0">Johnathan Doe</p>
                                    </div>
                                </div>
                                <div class="bg-light-primary badge">
                                    <p class="fs-3 text-primary fw-semibold mb-0">+68</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-7">
                                <div class="d-flex">
                                    <div
                                        class="p-6 bg-light-success rounded me-6 d-flex align-items-center justify-content-center">
                                        <i class="ti ti-grid-dots text-success fs-6"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fs-4 fw-semibold">Best Seller</h6>
                                        <p class="fs-3 mb-0">MaterialPro Admin</p>
                                    </div>
                                </div>
                                <div class="bg-light-success badge">
                                    <p class="fs-3 text-success fw-semibold mb-0">+68</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex">
                                    <div
                                        class="p-6 bg-light-danger rounded me-6 d-flex align-items-center justify-content-center">
                                        <i class="ti ti-grid-dots text-danger fs-6"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fs-4 fw-semibold">Most Commented</h6>
                                        <p class="fs-3 mb-0">Ample Admin</p>
                                    </div>
                                </div>
                                <div class="bg-light-danger badge">
                                    <p class="fs-3 text-danger fw-semibold mb-0">+68</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('customJs')
    <!-- <script src="{{ asset('assets/js/dashboard.js') }}"></script> -->
@endsection
