@extends('layouts.app')
@section('customCss')
    <style>
        .bg-hover:hover {
            background-color: rgba(var(--bs-light-primary-rgb), 1) !important;
        }
    </style>

@endsection
@section('content')
    <div class="container-fluid px-5 " style="max-width: -webkit-fill-available;">
        <div class="row">
            <div class="col-lg-12">
                @if(session('hotelId') === null && auth()->user()->userType === 'admin')
                    <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="fa-solid fa-triangle-exclamation fs-8 mx-4"></i>
                        <div>
                            <strong>Oops!</strong> You don't have a hotel assigned yet.<br>
                            Please <a href="{{ route('mgmt-hotels') }}" class="alert-link fw-bold">add a hotel</a> to continue
                            managing
                            items.
                        </div>
                    </div>
                @endif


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
            <!-- Ganaral -->
            <div class="col-lg-3">
                <div class="card w-100">
                    <div class="card-header d-flex justify-content-center bg-primary-subtle">
                        <h4 class="mb-0">General</h4>
                    </div>
                    <div class="card-body py-2 px-0">
                        <ul>
                            {{--
                            <li class="bg-hover py-2 px-4  d-flex align-items-center justify-content-center dropdown-item">
                                <a href="javascript:void(0)" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Daily Submit</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            --}}
                            <x-menu-link permission="page.Purchase" route="purchase" label="Purchase" />
                            <hr class="m-1">
                            <x-menu-link permission="page.Sale" route="sale" label="Sale" />
                            <hr class="m-1">
                            <x-menu-link permission="page.Bill" route="" label="Bill" />
                            <hr class="m-1">
                            <x-menu-link permission="page.Bulk TP Uploads" route="purchase.bulk" label="Bulk TP Uploads" />
                            <hr class="m-1">
                            <x-menu-link permission="page.Bulk Sale Uploads" route="sale.bulk" label="Bulk Sale Uploads" />
                            <hr class="m-1">
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Report -->
            <div class="col-lg-6 ">
                <div class="card w-100">
                    <div class="card-header d-flex justify-content-center bg-primary-subtle">
                        <h4 class="mb-0">Reports</h4>
                    </div>
                    <div class="card-body py-2 px-0">
                        <div class="row">
                            <div class="col-lg-6">
                                <ul>
                                    <x-menu-link permission="report.FLR-3A" route="flr3a.index" label="FLR - 3A" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.FLR-3 (Chatai)" route="" label="FLR - 3 (Chatai)" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.FLR-4" route="flr4" label="FLR - 4" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.FLR-5" route="" label="FLR - 5" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.FLR-6" route="" label="FLR - 6" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.TP Analysis" route="tpAnalysis" label="TP Analysis" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.Retail Sale (Bulk Ltr)" route="retailSale"
                                        label="Retail Sale (Bulk Ltr)" />
                                    <hr class="m-1">

                                </ul>
                            </div>
                            <div class="col-lg-6">
                                <ul>
                                    <x-menu-link permission="report.Daily Sale (Bulk Ltr)" route="dailySaleBLR"
                                        label="Daily Sale (Bulk Ltr)" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.Daily Sale" route="dailySale" label="Daily Sale" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.Purchase & Sale" route="pur-sale"
                                        label="Purchase & Sale" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.Country Liquor (Brand)" route=""
                                        label="Country Liquor (Brand)" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.Country Liquor (Chatai)" route=""
                                        label="Country Liquor (Chatai)" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.Country Liquor (TP Analysis)" route=""
                                        label="Country Liquor (TP Analysis)" />
                                    <hr class="m-1">
                                    <x-menu-link permission="report.Country Liquor (Statement)" route=""
                                        label="Country Liquor (Statement)" />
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
                    <div class="card-header d-flex justify-content-center bg-primary-subtle">
                        <h4 class="mb-0">Setup</h4>
                    </div>
                    <div class="card-body py-2 px-0">
                        <ul>
                            <li class="bg-hover py-2 px-4 d-flex align-items-center justify-content-center dropdown-item">
                                <a href="{{ route('globalItem') }}" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Global Item List</h6>
                                    </div>
                                </a>
                            </li>
                            <hr class="m-1">
                            <x-menu-link permission="page.My Item List" route="myItem" label="My Item List" />
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4 d-flex align-items-center justify-content-center dropdown-item">
                                <a href="{{ route('changeCompany') }}" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Change Company</h6>
                                    </div>
                                </a>
                            </li>
                            {{--
                            <x-menu-link permission="" route="changeCompany" label="Change Company" />
                            --}}
                            <hr class="m-1">
                            {{--
                            <x-menu-link permission="" route="" label="Change Password" />
                            <hr class="m-1">
                            --}}
                            <x-menu-link permission="" route="userActivity" label="User Activities" />
                            <hr class="m-1">
                            <li class="bg-hover py-2 px-4 d-flex align-items-center justify-content-center dropdown-item">
                                <a href="{{ route('supplier') }}" class="">
                                    <div class="w-75 d-inline-block v-middle">
                                        <h6 class="mb-1 fw-semibold">Supplier</h6>
                                    </div>
                                </a>
                            </li>
                            {{--
                            <x-menu-link permission="" route="supplier" label="Supplier" />
                            --}}
                            <hr class="m-1">
                            <x-menu-link permission="" route="" label="Permit Holder List" />
                            <hr class="m-1">
                        </ul>
                    </div>
                </div>
            </div>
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
    </div>
@endsection
@section('customJs')
    <!-- <script src="{{ asset('assets/js/dashboard.js') }}"></script> -->
@endsection