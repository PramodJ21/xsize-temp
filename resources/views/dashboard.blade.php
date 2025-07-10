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
            <!-- Employee Salary -->
            <div class="col-lg-3 ">
                <div class="card w-100">
                    <div class="card-header d-flex justify-content-center">
                        <h4 class="mb-0">Ganaral</h4>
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
            </div>
            <!-- Project -->
            <div class="col-lg-3">

                <div class="row">
                    <!-- Customers -->
                    <div class="col-sm-6">
                        <div class="card">
                            <div class="card-body pb-0 mb-xxl-4 pb-1">
                                <p class="mb-1 fs-3">Customers</p>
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
                    <div class="col-sm-6">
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
                <!-- Comming Soon -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-7 pb-2">
                            <div class="me-3 pe-1">
                                <img src="{{ asset('assets/images/profile/user-1.jpg') }}" class="shadow-warning rounded-2"
                                    alt="" width="72" height="72" />
                            </div>
                            <div>
                                <h5 class="fw-semibold fs-5 mb-2"> Super awesome, Vue coming soon! </h5>
                                <p class="fs-3 mb-0">22 March, 2023</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <ul class="hstack mb-0">
                                <li class="ms-n8">
                                    <a href="javascript:void(0)" class="me-1">
                                        <img src="{{ asset('assets/images/profile/user-2.jpg') }}"
                                            class="rounded-circle border border-2 border-white" width="44" height="44"
                                            alt="" />
                                    </a>
                                </li>
                                <li class="ms-n8">
                                    <a href="javascript:void(0)" class="me-1">
                                        <img src="{{ asset('assets/images/profile/user-3.jpg') }}"
                                            class="rounded-circle border border-2 border-white" width="44" height="44"
                                            alt="" />
                                    </a>
                                </li>
                                <li class="ms-n8">
                                    <a href="javascript:void(0)" class="me-1">
                                        <img src="{{ asset('assets/images/profile/user-4.jpg') }}"
                                            class="rounded-circle border border-2 border-white" width="44" height="44"
                                            alt="" />
                                    </a>
                                </li>
                                <li class="ms-n8">
                                    <a href="javascript:void(0)" class="me-1">
                                        <img src="{{ asset('assets/images/profile/user-5.jpg') }}"
                                            class="rounded-circle border border-2 border-white" width="44" height="44"
                                            alt="" />
                                    </a>
                                </li>
                            </ul>
                            <a href="#" class="bg-light rounded py-1 px-8 d-flex align-items-center ">
                                <i class="ti ti-message-2 fs-6 text-primary"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Selling Products -->
            <div class="col-lg-3 d-flex align-items-strech">
                <div class="card bg-primary border-0 w-100">
                    <div class="card-body pb-0">
                        <h5 class="fw-semibold mb-1 text-white card-title"> Best Selling Products </h5>
                        <p class="fs-3 mb-3 text-white">Overview 2023</p>
                        <div class="text-center mt-3">
                            <img src="{{ asset('assets/images/backgrounds/piggy.png') }}" class="img-fluid" alt="" />
                        </div>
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
