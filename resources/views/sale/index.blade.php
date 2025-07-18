@extends('layouts.app')

@section('content')
<div class="container-fluid px-5 " style="max-width: -webkit-fill-available;">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-3">
                        <h4 class="fw-semibold mb-0">Sale</h4>
                    </div>
                    <div class="col-6">
                        <form class="d-flex" role="search">
                            <input class="form-control me-2 border-dark" type="search" placeholder="Enter Name Or Id" aria-label="Search" />
                            <button class="btn btn-outline-success" type="submit">Search</button>
                        </form>
                    </div>
                    <div class="col-3">
                        <div class="text-center">
                            <a class="btn btn-primary"
                                href="{{ route('sale.create') }}"><i class="ti ti-plus"></i> Add Sale</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
            <strong>{{ session('success') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
            <strong>{{ session('error') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        <div class="product-list">
            <div class="card">
                <div class="card-body p-3">
                    <table class="table align-middle text-nowrap mb-0 text-center">
                        <thead>
                            <tr class="table-primary">
                                <th scope="col">Sr.No</th>
                                <th scope="col">ID</th>
                                <th scope="col">Date</th>
                                <th scope="col">Created</th>
                                <th scope="col">Modified</th>


                            </tr>
                        </thead>
                        <tbody>
                            <tr class="productRow">
                                <td class="text-center">
                                    <h6 class="fw-semibold mb-0">1</h6>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('sale.view') }}">
                                        <h6 class="fw-semibold mb-0">45123</h6>
                                    </a>
                                </td>
                                <td class="text-center">
                                    <p class="mb-0 fw-normal">12-21-25</p>
                                </td>
                                <td class="text-center">
                                    <p class="mb-0 fw-normal">23-24-25</p>
                                </td>
                                <td class="text-center">
                                    <p class="mb-0 fw-normal">Indian</p>
                                </td>


                            <tr>
                                <td colspan="8"> No Data Found !</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                    <strong>{{ session('error') }}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <div class="product-list">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-end mb-3">
                            <div class="col-3">
                                <form class="d-flex" role="search">
                                    <input class="form-control me-2 border-dark" type="search"
                                        placeholder="Enter Name Or Id" aria-label="Search" />
                                    <button class="btn btn-outline-success" type="submit">Search</button>
                                </form>
                            </div>
                        </div>
                        <table class="table align-middle text-nowrap mb-0 text-center">
                            <thead>
                                <tr class="table-primary">
                                    <th scope="col">Sr.No</th>
                                    <th scope="col">ID</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Created</th>
                                    <th scope="col">Modified</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="productRow">
                                    <td class="text-center">
                                        <h6 class="fw-semibold mb-0">1</h6>
                                    </td>
                                    <td class="text-center">
                                        <h6 class="fw-semibold mb-0">45123</h6>
                                    </td>
                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">12-21-25</p>
                                    </td>
                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">23-24-25</p>
                                    </td>
                                    <td class="text-center">
                                        <p class="mb-0 fw-normal">Indian</p>
                                    </td>
                                    <td class="text-center">
                                        <a class="btn btn-outline-primary btn-sm" href="{{ route('myItemList.edit') }}">
                                            <i class="fa-solid fa-pen"></i></a>
                                        <!-- <button class="btn btn-outline-primary btn-sm"><i
                                                            class="fa-regular fa-eye"></i></button> -->
                                        <button class="btn btn-outline-primary btn-sm sa-confirm" data-id="" data-name=""><i
                                                class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="8"> No Data Found !</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer text-body-secondary">
                        <!-- Pagination or other footer content -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
